<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderNote;
use App\Models\OrderStatusHistory;
use App\Models\ProductVariant;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(): View|RedirectResponse
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kamu masih kosong.');
        }

        $variants = ProductVariant::with('product')
            ->whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->whereHas('product', fn ($q) => $q->where('is_active', true))
            ->get()
            ->keyBy('id');

        $items = [];
        $subtotal = 0;

        foreach ($cart as $variantId => $qty) {
            $variant = $variants->get((int) $variantId);
            if (! $variant || $variant->stock < 1) {
                continue;
            }
            $qty = max(1, min((int) $qty, $variant->stock));
            $lineTotal = $variant->price * $qty;
            $subtotal += $lineTotal;
            $items[] = [
                'variant' => $variant,
                'product' => $variant->product,
                'quantity' => $qty,
                'line_total' => $lineTotal,
            ];
        }

        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', 'Produk di keranjang tidak tersedia atau stok habis.');
        }

        $shippingFee = (int) (Setting::getValue('shipping_fee', '8000') ?? 8000);
        $storeAddress = Setting::getValue('store_address', 'Jl. Kampus Merdeka No. 12');

        return view('checkout.show', compact('items', 'subtotal', 'shippingFee', 'storeAddress'));
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kamu masih kosong.');
        }

        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:120'],
            'recipient_phone' => ['required', 'string', 'regex:/^08[0-9]{8,13}$/'],
            'delivery_method' => ['required', 'in:delivery,pickup'],
            'payment_method' => ['required', 'in:transfer,cod'],
            'shipping_address' => ['required_if:delivery_method,delivery', 'nullable', 'string', 'max:500'],
            'note' => ['nullable', 'string', 'max:500'],
        ], [
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'recipient_phone.required' => 'Nomor HP penerima wajib diisi.',
            'recipient_phone.regex' => 'Format nomor HP harus diawali 08 dan berisi 10-15 digit.',
            'shipping_address.required_if' => 'Alamat pengiriman wajib diisi jika memilih diantar.',
        ]);

        $user = $request->user();
        $shippingFeeRate = (int) (Setting::getValue('shipping_fee', '8000') ?? 8000);
        $shippingFee = $validated['delivery_method'] === Order::DELIVERY_DELIVERY ? $shippingFeeRate : 0;

        $order = DB::transaction(function () use ($cart, $validated, $user, $shippingFee) {
            $variantIds = array_keys($cart);
            $variants = ProductVariant::with('product')
                ->whereIn('id', $variantIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0;
            $orderItemsData = [];

            foreach ($cart as $variantId => $qty) {
                $qty = (int) $qty;
                $variant = $variants->get((int) $variantId);

                if (! $variant || ! $variant->is_active || ! $variant->product || ! $variant->product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'Salah satu produk di keranjang sudah tidak tersedia.',
                    ]);
                }

                if ($qty < 1 || $variant->stock < $qty) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$variant->product->name} ({$variant->label}) tidak mencukupi (tersisa {$variant->stock}).",
                    ]);
                }

                $variant->decrement('stock', $qty);
                $lineSubtotal = $variant->price * $qty;
                $subtotal += $lineSubtotal;

                $orderItemsData[] = [
                    'product_id' => $variant->product_id,
                    'product_variant_id' => $variant->id,
                    'product_name' => $variant->product->name,
                    'variant_label' => $variant->label,
                    'price' => $variant->price,
                    'quantity' => $qty,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $isTransfer = $validated['payment_method'] === Order::PAYMENT_TRANSFER;
            $initialStatus = $isTransfer ? Order::STATUS_AWAITING_PAYMENT : Order::STATUS_AWAITING_CONFIRMATION;

            $order = Order::create([
                'order_number' => 'CML-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'user_id' => $user->id,
                'recipient_name' => $validated['recipient_name'],
                'recipient_phone' => $validated['recipient_phone'],
                'delivery_method' => $validated['delivery_method'],
                'payment_method' => $validated['payment_method'],
                'shipping_address' => $validated['delivery_method'] === Order::DELIVERY_DELIVERY
                    ? $validated['shipping_address']
                    : null,
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'total' => $subtotal + $shippingFee,
                'status' => $initialStatus,
                'payment_deadline' => $isTransfer ? now()->addHours(24) : null,
            ]);

            foreach ($orderItemsData as $itemData) {
                OrderItem::create(array_merge($itemData, ['order_id' => $order->id]));
            }

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => $initialStatus,
                'actor_id' => $user->id,
                'actor_role' => $user->role,
                'note' => $isTransfer
                    ? 'Pesanan dibuat. Menunggu pembayaran transfer maksimal 24 jam.'
                    : 'Pesanan COD dibuat. Menunggu konfirmasi admin.',
                'created_at' => now(),
            ]);

            if (! empty($validated['note'])) {
                OrderNote::create([
                    'order_id' => $order->id,
                    'user_id' => $user->id,
                    'sender_role' => 'customer',
                    'message' => $validated['note'],
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('orders.show', $order)
            ->with('success', "Pesanan {$order->order_number} berhasil dibuat!");
    }
}
