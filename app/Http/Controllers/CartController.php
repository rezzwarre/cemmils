<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = session('cart', []);
        $variantIds = array_keys($cart);

        $variants = ProductVariant::with('product')
            ->whereIn('id', $variantIds)
            ->where('is_active', true)
            ->whereHas('product', fn ($q) => $q->where('is_active', true))
            ->get()
            ->keyBy('id');

        $items = [];
        $subtotal = 0;

        foreach ($cart as $variantId => $qty) {
            $variant = $variants->get((int) $variantId);
            if (! $variant) {
                continue;
            }
            $qty = max(1, min((int) $qty, $variant->stock));
            if ($variant->stock <= 0) {
                continue;
            }
            $lineTotal = $variant->price * $qty;
            $subtotal += $lineTotal;
            $items[] = [
                'variant' => $variant,
                'product' => $variant->product,
                'quantity' => $qty,
                'line_total' => $lineTotal,
            ];
        }

        return view('cart.index', compact('items', 'subtotal'));
    }

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $variant = ProductVariant::with('product')
            ->where('is_active', true)
            ->whereHas('product', fn ($q) => $q->where('is_active', true))
            ->findOrFail($validated['variant_id']);

        if ($variant->stock < 1) {
            return back()->with('error', 'Maaf, stok varian ini sedang habis.');
        }

        $cart = session('cart', []);
        $currentQty = (int) ($cart[$variant->id] ?? 0);
        $newQty = $currentQty + (int) $validated['quantity'];

        if ($newQty > $variant->stock) {
            return back()->with('error', "Stok tersisa hanya {$variant->stock} pcs untuk varian {$variant->label}.");
        }

        $cart[$variant->id] = $newQty;
        session(['cart' => $cart]);

        return back()->with('success', "{$variant->product->name} ({$variant->label}) ditambahkan ke keranjang.");
    }

    public function update(Request $request, int $variantId): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $cart = session('cart', []);

        if ($validated['quantity'] === 0) {
            unset($cart[$variantId]);
            session(['cart' => $cart]);

            return redirect()->route('cart.index')->with('success', 'Item dihapus dari keranjang.');
        }

        $variant = ProductVariant::where('is_active', true)
            ->whereHas('product', fn ($q) => $q->where('is_active', true))
            ->findOrFail($variantId);

        if ($validated['quantity'] > $variant->stock) {
            return redirect()->route('cart.index')->with('error', "Stok {$variant->label} tersisa {$variant->stock} pcs.");
        }

        $cart[$variantId] = (int) $validated['quantity'];
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Jumlah keranjang diperbarui.');
    }

    public function remove(int $variantId): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$variantId]);
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Item dihapus dari keranjang.');
    }
}
