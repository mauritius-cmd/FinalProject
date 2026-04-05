<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class AdminController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        return view('admin.dashboard', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'  => 'required',
            'nama_barang'  => 'required|string|min:5|max:80',
            'harga'        => 'required|integer',
            'jumlah'       => 'required|integer',
            'foto'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('products', 'public');
        }

        Product::create([
            'category_id' => $request->category_id,
            'nama_barang' => $request->nama_barang,
            'harga'       => $request->harga,
            'jumlah'      => $request->jumlah,
            'foto'        => $fotoPath,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id' => 'required',
            'nama_barang' => 'required|string|min:5|max:80',
            'harga'       => 'required|integer',
            'jumlah'      => 'required|integer',
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $fotoPath = $product->foto;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('products', 'public');
        }

        $product->update([
            'category_id' => $request->category_id,
            'nama_barang' => $request->nama_barang,
            'harga'       => $request->harga,
            'jumlah'      => $request->jumlah,
            'foto'        => $fotoPath,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Barang berhasil diupdate!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Barang berhasil dihapus!');
    }
}