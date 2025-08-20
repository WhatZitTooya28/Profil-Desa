<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use db;

class pemasokController extends Controller
{
    public function index()
    {
        return view('Admin.pemasok.list')
            ->with('judul', 'Daftar Produk');
    }

    public function create()
    {
        return view('Admin.pemasok.form')
            ->with('judul', 'Form Data Kategori');
    }

    public function store(Request $r)
    {
        $x = array(
            'kode' => $r->kode,
            'nama' => $r->nama,
            'alamat' => $r->alamat,
            'hp' => $r->hp,
        );

        $pesan = '';
        $rec = \DB::table('tbpemasok')
            ->where('kode', $r->kode)
            ->first();
        if ($rec == null) {

            \DB::table('tbpemasok')->insertgetId($x);
        } else {
            $pesan = "Pemasok Sudah Terdaftar...";
        }

        return view('Admin.pemasok.list')
            ->with('judul', 'Daftar Produk')
            ->with('pesan', $pesan);
    }

    public function update(Request $r)
    {
        $x = array(
            'kode' => $r->kode,
            'nama' => $r->nama,
            'alamat' => $r->alamat,
            'hp' => $r->hp,
        );

        \DB::table('tbpemasok')
            ->where('kode', $r->kode)
            ->update($x);

        return view('Admin.pemasok.list')
            ->with('judul', 'Daftar Produk');
    }

    public function show($id)
    {
        return view('Admin.pemasok.edit')
            ->with('judul', 'Form Edit Data Produk')
            ->with('id', $id);
    }

    public function destroy(Request $r)
    {
        \DB::table('tbpemasok')
            ->where('id', $r->id)
            ->delete();

        return view('Admin.pemasok.list')
            ->with('judul', 'Daftar Produk');
    }
}
