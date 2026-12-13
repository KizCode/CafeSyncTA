<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductsController extends Controller
{
    /**
     * Menampilkan daftar semua produk.
     */
    public function index()
    {
        $products = Products::latest()->get();

        return view('admin.products.index', compact('products'));
    }

    /**
     * Menampilkan form tambah produk baru.
     */
    public function create()
    {
        $products = Products::query()
            ->orderBy('name')
            ->get(['name']);

        return view('admin.products.create', compact('products'));
    }



    /**
     * Menyimpan produk baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'sku'      => ['required', 'string', 'max:100', 'unique:products,sku'],
            'category' => ['required', 'string', 'max:100'],
            'price'    => ['required', 'numeric', 'min:0'],
            'stock'    => ['required', 'integer', 'min:0'],
        ]);

        Products::create([
            'name'     => $request->name,
            'sku'      => $request->sku,
            'category' => $request->category,
            'price'    => $request->price,
            'stock'    => $request->stock,
            'sold'     => 0,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail produk.
     */
    public function show(Products $product)
    {
        return redirect()->route('admin.products.edit', $product);
    }

    /**
     * Menampilkan form edit produk.
     */
    public function edit(Products $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    /**
     * Memperbarui data produk di database.
     */
    public function update(Request $request, Products $product)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'sku'      => ['required', 'string', 'max:100', Rule::unique('products')->ignore($product->id)],
            'category' => ['required', 'string', 'max:100'],
            'price'    => ['required', 'numeric', 'min:0'],
            'stock'    => ['required', 'integer', 'min:0'],
        ]);

        $product->update([
            'name'     => $request->name,
            'sku'      => $request->sku,
            'category' => $request->category,
            'price'    => $request->price,
            'stock'    => $request->stock,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    /**
     * Menghapus produk dari database.
     */
    public function destroy(Products $product)
    {
        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }
}