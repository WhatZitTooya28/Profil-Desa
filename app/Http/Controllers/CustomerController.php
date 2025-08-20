<?php

namespace App\Http\Controllers;

use DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index()
    {

        return view('fruitaa.content.home');
    }


    public function about()
    {
        return view('fruitaa.content.about');
    }

    public function shop()
    {
        return view('fruitaa.content.shop');
    }

    public function detail($id)
    {
        $barang = DB::table('tbbarang')->where('id', $id)->first();
        return view('fruitaa.content.detail', compact('barang'))
            ->with('id', $id);
    }

    public function cart()
    {
        return view('fruitaa.content.cart');
    }

    public function addToCart(Request $request, $id)
    {
        // Dapatkan nilai quantity dari input POST
        $quantity = $request->input('quantity', 1); // Default quantity is 1 if not specified
        $idpelanggan = auth()->user()->id;
        $barang = DB::table('tbbarang')->where('id', $id)->first(); 
    
        // memeriksa apakah barang sudah ada dikeranjang
        $existingCart = DB::table('tbcart')
            ->leftJoin('tbbarang', 'tbbarang.id', '=', 'tbcart.idbarang')
            ->select('tbcart.*', 'tbbarang.hargajual as hargajual')
            ->where('tbcart.idpelanggan', $idpelanggan)
            ->where('tbcart.idbarang', $id)
            ->first();
    
            // jika barang sudah ada dikeranjang
        if ($existingCart) {
            // Update qty dan harga total
            DB::table('tbcart')
                ->where('id', $existingCart->id)
                ->update([
                    'qty' => $existingCart->qty + $quantity,
                    'harga' => ($existingCart->qty + $quantity) * $barang->hargajual,
                ]);
        } else {
            // Jika barang belum ada dikeranjang Insert item baru ke keranjang
            DB::table('tbcart')->insert([
                'idpelanggan' => $idpelanggan,
                'idbarang' => $id,
                'qty' => $quantity,
                'harga' => $quantity * $barang->hargajual,
                'tanggal' => now(),
            ]);
        }
    
        return redirect()->back();
    }

    public function deleteCart(Request $r)
    {
        // dd(Auth::id(), $r->id);
        if ($r->id) {
            \DB::table('tbcart')

                ->where('idpelanggan', Auth::id())
                ->where('idbarang', $r->id)
                ->delete();

            return redirect()->back();
        }
    }


    public function contact()
    {
        return view('fruitaa.content.contact');
    }

    public function thanks()
    {
        return view('fruitaa.content.thankyou');
    }

}
