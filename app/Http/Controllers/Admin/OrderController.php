<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderNote;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', '');
        $search = trim((string) $request->query('q', ''));

        $orders = Order::with(['user', 'latestPayment'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $escaped = addcslashes($search, '%_');
                $q->where(function ($sub) use ($escaped) {
                    $sub->where('order_number', 'like', "%{$escaped}%")
                        ->orWhere('recipient_name', 'like', "%{$escaped}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $statuses = Order::statusLabels();

        return view('admin.orders.index', compact('orders', 'statuses', 'status', 'search'));
    }

    public function show(Order $order): View
    {
        if ($order->isPaymentExpired()) {
            $order->cancelIfExpired();
        }

        $order->load(['user', 'items', 'payments', 'notes.user', 'statusHistories.actor']);

        return view('admin.orders.show', compact('order'));
    }

    public function approvePayment(Request $request, Order $order): RedirectResponse
    {
        if ($order->status !== Order::STATUS_AWAITING_CONFIRMATION) {
            return back()->with('error', 'Pesanan tidak berada pada status menunggu konfirmasi.');
        }

        DB::transaction(function () use ($order, $request) {
            $latestPayment = $order->payments()->where('status', Payment::STATUS_PENDING)->latest()->first();
            if ($latestPayment) {
                $latestPayment->update([
                    'status' => Payment::STATUS_APPROVED,
                    'verified_by' => $request->user()->id,
                    'verified_at' => now(),
                ]);
            }

            $order->update(['status' => Order::STATUS_PROCESSING]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => Order::STATUS_PROCESSING,
                'actor_id' => $request->user()->id,
                'actor_role' => 'admin',
                'note' => $order->payment_method === Order::PAYMENT_COD
                    ? 'Admin mengonfirmasi pesanan COD. Pesanan diproses.'
                    : 'Admin menerima bukti pembayaran. Pesanan diproses.',
                'created_at' => now(),
            ]);
        });

        return back()->with('success', 'Pesanan dikonfirmasi dan masuk tahap Diproses.');
    }

    public function rejectPayment(Request $request, Order $order): RedirectResponse
    {
        if ($order->payment_method !== Order::PAYMENT_TRANSFER || $order->status !== Order::STATUS_AWAITING_CONFIRMATION) {
            return back()->with('error', 'Penolakan bukti hanya berlaku untuk transfer yang menunggu konfirmasi.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi agar pelanggan tahu perbaikannya.',
        ]);

        DB::transaction(function () use ($order, $request, $validated) {
            $latestPayment = $order->payments()->where('status', Payment::STATUS_PENDING)->latest()->first();
            if ($latestPayment) {
                $latestPayment->update([
                    'status' => Payment::STATUS_REJECTED,
                    'rejection_reason' => $validated['rejection_reason'],
                    'verified_by' => $request->user()->id,
                    'verified_at' => now(),
                ]);
            }

            $order->update(['status' => Order::STATUS_PROOF_REJECTED]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => Order::STATUS_PROOF_REJECTED,
                'actor_id' => $request->user()->id,
                'actor_role' => 'admin',
                'note' => 'Bukti pembayaran ditolak: ' . $validated['rejection_reason'],
                'created_at' => now(),
            ]);
        });

        return back()->with('success', 'Bukti pembayaran ditolak. Pelanggan dapat mengunggah ulang bukti.');
    }

    public function markReadyOrDelivering(Request $request, Order $order): RedirectResponse
    {
        if ($order->status !== Order::STATUS_PROCESSING) {
            return back()->with('error', 'Hanya pesanan berstatus Diproses yang dapat ditandai siap/diantar.');
        }

        DB::transaction(function () use ($order, $request) {
            $order->update(['status' => Order::STATUS_READY_OR_DELIVERING]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => Order::STATUS_READY_OR_DELIVERING,
                'actor_id' => $request->user()->id,
                'actor_role' => 'admin',
                'note' => $order->delivery_method === Order::DELIVERY_PICKUP
                    ? 'Pesanan siap diambil di tempat.'
                    : 'Pesanan sedang diantar ke alamat pelanggan.',
                'created_at' => now(),
            ]);
        });

        return back()->with('success', 'Status pesanan diperbarui ke Diantar / Siap diambil.');
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        if (in_array($order->status, [Order::STATUS_COMPLETED, Order::STATUS_CANCELLED], true)) {
            return back()->with('error', 'Pesanan ini tidak dapat dibatalkan.');
        }

        $validated = $request->validate([
            'cancel_reason' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($order, $request, $validated) {
            $order->restoreStock();
            $order->update([
                'status' => Order::STATUS_CANCELLED,
                'cancelled_at' => now(),
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => Order::STATUS_CANCELLED,
                'actor_id' => $request->user()->id,
                'actor_role' => 'admin',
                'note' => 'Dibatalkan admin' . (! empty($validated['cancel_reason']) ? ': ' . $validated['cancel_reason'] : '.'),
                'created_at' => now(),
            ]);
        });

        return back()->with('success', 'Pesanan dibatalkan dan stok produk telah dikembalikan.');
    }

    public function replyNote(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        OrderNote::create([
            'order_id' => $order->id,
            'user_id' => $request->user()->id,
            'sender_role' => 'admin',
            'message' => $validated['message'],
        ]);

        return back()->with('success', 'Balasan catatan terkirim ke pelanggan.');
    }

    public function updateAddress(Request $request, Order $order): RedirectResponse
    {
        if (! $order->canChangeAddress()) {
            return back()->with('error', 'Alamat tidak bisa diubah karena pesanan sudah dikirim atau selesai.');
        }

        $validated = $request->validate([
            'shipping_address' => ['required', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($order, $request, $validated) {
            $order->update([
                'shipping_address' => $validated['shipping_address'],
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => $order->status,
                'actor_id' => $request->user()->id,
                'actor_role' => 'admin',
                'note' => 'Alamat pengiriman diperbarui admin sesuai permintaan pelanggan.',
                'created_at' => now(),
            ]);
        });

        return back()->with('success', 'Alamat pengiriman diperbarui.');
    }
}
