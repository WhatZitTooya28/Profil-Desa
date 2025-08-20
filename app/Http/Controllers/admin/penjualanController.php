<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index()
    {
        $records = DB::table('jual')
            ->leftJoin('users', 'users.id', '=', 'jual.idpelanggan')
            ->select('jual.*', 'users.name as namapelanggan')
            ->get();

        return view('Admin.daftarpenjualan.list', [
            'judul' => 'Daftar Produk',
            'records' => $records
        ]);
    }

    public function store(Request $request)
    {
        $x = [
            'nobukti' => $request->nobukti,
            'tgl' => $request->tgl,
            'idpelanggan' => $request->idpelanggan,
            'total' => $request->total,
        ];

        $pesan = '';
        $record = DB::table('jual')
            ->where('nobukti', $request->nobukti)
            ->first();

        if ($record == null) {
            DB::table('jual')->insert($x);
        } else {
            $pesan = "Penjualan Sudah Terdaftar...";
        }

        $records = DB::table('jual')
            ->leftJoin('users', 'users.id', '=', 'jual.idpelanggan')
            ->select('jual.*', 'users.name as namapelanggan')
            ->get();

        return view('Admin.daftarpenjualan.list', [
            'judul' => 'Daftar Produk',
            'pesan' => $pesan,
            'records' => $records
        ]);
    }

    public function status()
    {
        $records = DB::table('jual')
            ->leftJoin('users', 'users.id', '=', 'jual.idpelanggan')
            ->select('jual.*', 'users.name as namapelanggan')
            ->get();

        return view('Admin.daftarpenjualan.list', [
            'judul' => 'Daftar Produk',
            'records' => $records
        ]);
    }

    public function verifikasi(Request $request, $nobukti)
    {
        DB::table('jual')
            ->where('nobukti', $nobukti)
            ->update(['status' => 'BERHASIL']);

        return redirect()->back();
    }

    public function detailpenjualan($nobukti)
    {
        $jual = DB::table('jual')
                ->leftJoin('users', 'users.id', '=', 'jual.idpelanggan')
                ->leftJoin('mutasi', 'mutasi.nobukti', '=', 'jual.nobukti')
                ->leftJoin('tbbarang', 'tbbarang.id','=','mutasi.idbarang', 'tbbarang.hargajual','=','mutasi.harga')
                ->select('jual.*', 'users.name as namapelanggan','tbbarang.nama as namabarang', 'tbbarang.hargajual as hargajual', 'mutasi.qty as qty', 'jual.total as totalharga')
                ->where('jual.nobukti', $nobukti)
                ->get(); // Menggunakan get() untuk mengambil semua hasil yang sesuai

        return view('Admin.daftarpenjualan.detail', compact('jual'));
    }    

}

