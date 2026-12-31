<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('category', ''));

        $categories = Category::orderBy('sort_order')->orderBy('name')->get();

        $productsQuery = Product::visible()
            ->with(['category', 'activeVariants'])
            ->when($search !== '', function ($query) use ($search) {
                $escaped = addcslashes($search, '%_');
                $query->where('name', 'like', "%{$escaped}%");
            })
            ->when($categorySlug !== '', function ($query) use ($categorySlug) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
            })
            ->latest();

        $products = $productsQuery->get();

        $featuredProducts = Product::visible()
            ->where('is_featured', true)
            ->with(['category', 'activeVariants'])
            ->take(4)
            ->get();

        $shippingFee = (int) (Setting::getValue('shipping_fee', '8000') ?? 8000);
        $storeAddress = Setting::getValue('store_address', 'Jl. Kampus Merdeka No. 12');

        return view('home', compact(
            'categories',
            'products',
            'featuredProducts',
            'search',
            'categorySlug',
            'shippingFee',
            'storeAddress'
        ));
    }

    public function show(Product $product): View
    {
        if (! $product->is_active && ! auth()->user()?->isAdmin()) {
            abort(404);
        }

        $product->load(['category', 'activeVariants']);

        $relatedProducts = Product::visible()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->with(['category', 'activeVariants'])
            ->take(3)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
