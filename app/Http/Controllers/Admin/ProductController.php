<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Http\Requests\ProductRequest;


class ProductController extends Controller
{
   public function create()
    {
        return view('admin.products.create');
    }

   public function store(ProductRequest $request)
    {
        $validated = $request->validated();

        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::lower(Str::random(5));
        $validated['is_featured'] = $request->boolean('is_featured');

        Product::create($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }
    public function edit(Product $product)
{
    return view('admin.products.edit', compact('product'));
}

public function update(ProductRequest $request, Product $product)
    {
        $validated = $request->validated();

        if ($product->name !== $validated['name']) {
            $validated['slug'] = Str::slug($validated['name']) . '-' . Str::lower(Str::random(5));
        }
        $validated['is_featured'] = $request->boolean('is_featured');

        $product->update($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
{
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
/** 
     * Daftar produk untuk admin (Read). Mendukung pencarian ?q= dan filter ?category=.
     *
     * KELAS: method create, store, edit, update, dan destroy
     * akan ditambahkan di sini pada praktikum CRUD.
     */

    public function index(Request $request)
    {
        $products = Product::query()
            ->when($request->query('q'), fn ($query, $q) => $query->where('name', 'like', "%{$q}%"))
            ->when($request->query('category'), fn ($query, $category) => $query->where('category', $category))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
        ]);
    }
}
