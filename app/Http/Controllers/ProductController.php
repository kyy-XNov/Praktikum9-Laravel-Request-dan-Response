<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    // READ: Menampilkan produk
    public function index()
    {
        $products = Product::with('category')->get();
        // PERBAIKAN: Menghapus json_encode yang tidak perlu/mengembalikan (halaman)view dengan index/data produk)
        return view('products.index', compact('products'));
    }

    // CREATE: form tambah produk (umum view)
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    // STORE: simpan produk baru
    public function store(Request $request)
    {
        // PERBAIKAN: Tangkap hasil validasi ke dalam variabel $validated
        $validated = $request->validate([
            'name' => 'required|max:255',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        // PERBAIKAN: Gunakan $validated langsung
        Product::create($validated);

        // PERBAIKAN: Redirect ke halaman index dengan pesan sukses
        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil ditambahkan.');
    }

    // READ: Menampilkan detail produk
    public function show(string $id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('products.show', compact('product'));
    }

    // UPDATE: form edit produk (umum view)
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    // UPDATE: update produk
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product = Product::findOrFail($id);
        $product->update($validated);

        // PERBAIKAN: Redirect kembali ke halaman index
        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil diperbarui.');
    }

    // DELETE: hapus produk
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        // PERBAIKAN: Redirect kembali ke halaman index
        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil dihapus.');
    }
}