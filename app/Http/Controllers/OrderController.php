<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderNote;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class OrderController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): View
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->with(['items', 'latestPayment'])
            ->latest()
            ->get();

        foreach ($orders as $order) {
            if ($order->isPaymentExpired()) {
                $order->cancelIfExpired();
            }
        }

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $this->authorize('view', $order);

        if ($order->isPaymentExpired()) {
            $order->cancelIfExpired();
        }

        $order->load(['items', 'payments', 'notes.user', 'statusHistories.actor']);

        $bankAccounts = Setting::getValue('bank_accounts', 'BCA 1234567890 a.n. Cemmils Snack');
        $storeAddress = Setting::getValue('store_address', 'Jl. Kampus Merdeka No. 12');

        return view('orders.show', compact('order', 'bankAccounts', 'storeAddress'));
    }

    public function uploadProof(Request $request, Order $order): RedirectResponse
    {
        if ($order->isPaymentExpired()) {
            $order->cancelIfExpired();

            return back()->with('error', 'Batas waktu pembayaran 24 jam telah berakhir. Pesanan dibatalkan.');
        }

        $this->authorize('uploadProof', $order);

        $request->validate([
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'proof.required' => 'Pilih file bukti transfer terlebih dahulu.',
            'proof.mimes' => 'Format file harus JPG, PNG, atau PDF.',
            'proof.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $file = $request->file('proof');
        $extension = strtolower($file->getClientOriginalExtension() ?: 'bin');
        $safeFilename = Str::uuid()->toString() . '.' . $extension;
        $storedPath = $file->storeAs("payment-proofs/{$order->id}", $safeFilename, 'local');

        DB::transaction(function () use ($order, $request, $file, $storedPath) {
            Payment::create([
                'order_id' => $order->id,
                'user_id' => $request->user()->id,
                'proof_path' => $storedPath,
                'proof_original_name' => Str::limit($file->getClientOriginalName(), 180),
                'proof_mime_type' => $file->getMimeType() ?? 'application/octet-stream',
                'proof_size' => $file->getSize(),
                'status' => Payment::STATUS_PENDING,
            ]);

            $order->update([
                'status' => Order::STATUS_AWAITING_CONFIRMATION,
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => Order::STATUS_AWAITING_CONFIRMATION,
                'actor_id' => $request->user()->id,
                'actor_role' => $request->user()->role,
                'note' => 'Pelanggan mengunggah bukti pembayaran.',
                'created_at' => now(),
            ]);
        });

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu konfirmasi admin.');
    }

    public function showProof(Order $order, Payment $payment): BinaryFileResponse
    {
        $this->authorize('viewProof', $order);

        if ($payment->order_id !== $order->id) {
            abort(404);
        }

        if (! Storage::disk('local')->exists($payment->proof_path)) {
            abort(404, 'File bukti pembayaran tidak ditemukan.');
        }

        $fullPath = Storage::disk('local')->path($payment->proof_path);
        $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($payment->proof_original_name));

        return response()->file($fullPath, [
            'Content-Type' => $payment->proof_mime_type,
            'Content-Disposition' => 'inline; filename="' . $safeName . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function addNote(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('addNote', $order);

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ], [
            'message.required' => 'Pesan catatan tidak boleh kosong.',
        ]);

        OrderNote::create([
            'order_id' => $order->id,
            'user_id' => $request->user()->id,
            'sender_role' => 'customer',
            'message' => $validated['message'],
        ]);

        return back()->with('success', 'Catatan berhasil dikirim ke admin.');
    }

    public function confirmReceived(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('confirmReceived', $order);

        DB::transaction(function () use ($order, $request) {
            $order->update([
                'status' => Order::STATUS_COMPLETED,
                'completed_at' => now(),
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => Order::STATUS_COMPLETED,
                'actor_id' => $request->user()->id,
                'actor_role' => $request->user()->role,
                'note' => 'Pelanggan mengonfirmasi pesanan sudah diterima.',
                'created_at' => now(),
            ]);
        });

        return back()->with('success', 'Terima kasih! Pesanan ditandai selesai.');
    }
}
