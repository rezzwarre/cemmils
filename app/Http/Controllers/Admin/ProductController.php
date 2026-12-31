<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with(['category', 'variants'])->latest()->get();

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'is_active' => ['boolean'],
            'is_featured' => ['boolean'],
            'flavor' => ['required', 'string', 'max:100'],
            'size_label' => ['required', 'string', 'max:50'],
            'price' => ['required', 'integer', 'min:500'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $slug = Str::slug($validated['name']);
        if (Product::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::lower(Str::random(4));
        }

        $product = Product::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'],
            'image_path' => $imagePath,
            'is_active' => $request->boolean('is_active', true),
            'is_featured' => $request->boolean('is_featured', false),
        ]);

        ProductVariant::create([
            'product_id' => $product->id,
            'flavor' => $validated['flavor'],
            'size_label' => $validated['size_label'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'is_active' => true,
        ]);

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Produk berhasil ditambahkan. Kamu bisa menambah varian lainnya di sini.');
    }

    public function edit(Product $product): View
    {
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();
        $product->load('variants');

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'is_active' => ['boolean'],
            'is_featured' => ['boolean'],
        ]);

        $imagePath = $product->image_path;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'image_path' => $imagePath,
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return back()->with('success', 'Informasi produk diperbarui.');
    }

    public function toggleActive(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);

        return back()->with('success', $product->is_active ? 'Produk ditampilkan.' : 'Produk disembunyikan.');
    }

    public function storeVariant(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'flavor' => ['required', 'string', 'max:100'],
            'size_label' => ['required', 'string', 'max:50'],
            'price' => ['required', 'integer', 'min:500'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $product->variants()->create(array_merge($validated, ['is_active' => true]));

        return back()->with('success', 'Varian produk ditambahkan.');
    }

    public function updateVariant(Request $request, Product $product, ProductVariant $variant): RedirectResponse
    {
        if ($variant->product_id !== $product->id) {
            abort(404);
        }

        $validated = $request->validate([
            'flavor' => ['required', 'string', 'max:100'],
            'size_label' => ['required', 'string', 'max:50'],
            'price' => ['required', 'integer', 'min:500'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $variant->update([
            'flavor' => $validated['flavor'],
            'size_label' => $validated['size_label'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Varian diperbarui.');
    }

    public function destroyVariant(Product $product, ProductVariant $variant): RedirectResponse
    {
        if ($variant->product_id !== $product->id) {
            abort(404);
        }

        if ($product->variants()->count() <= 1) {
            return back()->with('error', 'Produk harus memiliki minimal satu varian.');
        }

        $variant->delete();

        return back()->with('success', 'Varian dihapus.');
    }
}
