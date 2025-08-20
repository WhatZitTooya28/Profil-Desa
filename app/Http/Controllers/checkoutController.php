<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class checkoutController extends Controller
{


    public function checkout()
    {
        $carts = DB::table('tbcart')
            ->leftJoin('tbbarang', 'tbbarang.id', '=', 'tbcart.idbarang')
            ->select('tbcart.*', 'tbbarang.hargajual as hargajual')
            ->where('idpelanggan', Auth::id())
            ->select('tbcart.*', 'tbbarang.*')
            ->get();

        $total = 0;

        foreach ($carts as $key => $value) {
            $total += $value->qty * $value->hargajual;
        }
        
        $pelanggan = DB::table('users')->where('id', Auth::id())->first();
        // dd($pelanggan);
        // dd($carts);
        return view('fruitaa.content.checkout', compact('carts', 'pelanggan', 'total'));
    }
    public function prosescheckout(Request $request)
    {
        // Generate nobukti
        $nobukti = 'J' . now()->format('YmdHis') . rand(1000, 9999);

        

        $user = Auth::user();

        $datakeranjang = DB::table('tbcart')
            ->where('idpelanggan', $user->id)
            ->get();

        $totalHarga = 0;
        foreach ($datakeranjang as $value) {

            $totalHarga +=  $value->harga;        
        }


        // Insert ke tabel tbjual
        DB::table('jual')->insert([
            'nobukti' => $nobukti,  
            'idpelanggan' => $user->id,
            'ket' => 'Pembelian Barang',
            'total' => $totalHarga,
            'status' => 'pending',
            'tgl' => now(),
            'foto' => $request->file('image')->store('public/bukti_pembayaran'),
        ]);

        // Looping untuk memproses insert ke tabel mutasi dan delete dari keranjang
        foreach ($datakeranjang as $item) {
            // Insert ke tabel mutasi
            DB::table('mutasi')->insert([
                'nobukti' => $nobukti,
                'mk' => 'K',
                'idbarang' => $item->idbarang,
                'qty' => $item->qty,
                'harga' => $item->harga,
                'status' => 1,
            ]);


            DB::table('tbcart')->where('id', $item->id)->delete();
        }

        return redirect('thanks');
    }
}
