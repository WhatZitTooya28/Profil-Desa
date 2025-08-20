<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class pembelianController extends Controller
{
    public function index()
    {
        Session::forget(['nobukti','idpemasok', 'tgl',]);

        return view('Admin.beli.list')
            ->with('judul', 'DAFTAR PEMBELIAN');
    }


    public function create()
    {

        // memeriksa apakah nobukti sudah ada atau belum
        if (!Session::has('nobukti')) {

            // membuat no bukti
            $angkaacak = str_pad(mt_rand(0, 999999999), 9, '0', STR_PAD_LEFT);
            $nobukti = 'B' . Carbon::now()->format('ymd') . $angkaacak;
            Session::put('nobukti', $nobukti);

            // mengambil nobukti dari session
        } else {
            $nobukti = Session::get('nobukti');
        }

        return view('Admin.beli.form')
            ->with('judul', 'Form Pembelian')
            ->with('nobukti', $nobukti);
    }

    public function store(Request $r)
    {
        // validasi input apakah sudah diinput semua atau belum
        $r->validate([
            'namabarang' => 'required',
            'idpemasok' => 'required',
            'qty' => 'required',
            'tgl' => 'required',
            'harga' => 'required',
            'ket' => 'required',
        ]);

        // mengambil no bukti dari session
        $nobukti = Session::get('nobukti');
        // mengambil data dari request
        $tgl = $r->input('tgl');
        $pemasok = $r->input('idpemasok');


        // menyimpan data ke tbbeli
        \DB::table('beli')->insert([
            'nobukti' => $nobukti,
            'namabarang' => $r->namabarang,
            'idpemasok' => $pemasok,
            'tgl' => $tgl,
            'qty' => $r->qty,
            'harga' => $r->harga,
            'subtotal' => $r->qty * $r->harga,
            'ket' => $r->ket,
        ]);

        \DB::table('mutasi')->insert([
            'nobukti' => $nobukti,
            'mk'=> 'M',
            'idbarang'=> $r->namabarang,
            'qty' => $r->qty,
            'harga' => $r->harga,
            'ket' => $r->ket,
        ]);


        Session::put('tgl', $r->tgl);
        Session::put('idpemasok', $r->idpemasok);



        return redirect()->back();
    }



    public function detailbeli($nobukti)
    {

        $rec=DB::table('beli')
                    ->leftJoin('tbpemasok', 'tbpemasok.id', '=', 'beli.idpemasok')
                    ->leftJoin('tbbarang', 'tbbarang.id', '=', 'beli.namabarang')
                    ->select('beli.*', 'tbbarang.nama as namabarang', DB::raw('SUM(beli.subtotal) as totalharga'))
                    ->where('beli.nobukti', $nobukti)
                    ->groupBy('tbbarang.id')
                    ->get();

    // Calculate the total price
    $totalHarga = $rec->sum(function ($item) {
        return $item->qty * $item->harga;
    });

    // Pass data to the view
    return view('Admin.beli.detail')
        ->with('judul', 'DETAIL BELI')
        ->with('rec', $rec)
        ->with('totalHarga', $totalHarga)
        ->with('nobukti', $nobukti);
    }


    public function deletebeli($id)
    {
        \DB::table('beli')
            ->where('id', $id)
            ->delete();

        return view('Admin.beli.list')
            ->with('judul', 'DAFTAR PEMBELIAN');
    }

}