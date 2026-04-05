<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Faktur;
use App\Models\FakturItem;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        return view('user.home', compact('products'));
    }

    public function faktur(Request $request)
    {
        $cart = session()->get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get();
        return view('user.faktur', compact('cart', 'products'));
    }

    public function addToCart(Request $request)
    {
        $cart = session()->get('cart', []);
        $productId = $request->product_id;
        $kuantitas = $request->kuantitas ?? 1;

        if (isset($cart[$productId])) {
            $cart[$productId] += $kuantitas;
        } else {
            $cart[$productId] = $kuantitas;
        }

        session()->put('cart', $cart);
        return redirect()->route('user.home')->with('success', 'Barang ditambahkan ke faktur!');
    }

    public function storeFaktur(Request $request)
    {
        $request->validate([
            'alamat_pengiriman' => 'required|string|min:10|max:100',
            'kode_pos'          => 'required|string|size:5',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('user.home')->with('error', 'Keranjang kosong!');
        }

        $nomorInvoice = 'INV-' . strtoupper(uniqid());
        $totalHarga = 0;

        $faktur = Faktur::create([
            'user_id'           => Auth::id(),
            'nomor_invoice'     => $nomorInvoice,
            'alamat_pengiriman' => $request->alamat_pengiriman,
            'kode_pos'          => $request->kode_pos,
            'total_harga'       => 0,
        ]);

        foreach ($cart as $productId => $kuantitas) {
            $product = Product::find($productId);
            $subtotal = $product->harga * $kuantitas;
            $totalHarga += $subtotal;

            FakturItem::create([
                'faktur_id'  => $faktur->id,
                'product_id' => $productId,
                'kuantitas'  => $kuantitas,
                'subtotal'   => $subtotal,
            ]);
            //BUAT NGURANGIN STOK
            $product->jumlah -= $kuantitas;
            $product->save();
        }

        $faktur->update(['total_harga' => $totalHarga]);
        session()->forget('cart');

        return redirect()->route('user.faktur.show', $faktur->id);
    }

    public function showFaktur($id)
    {
        $faktur = Faktur::with('items.product')->findOrFail($id);
        return view('user.show_faktur', compact('faktur'));
    }
}