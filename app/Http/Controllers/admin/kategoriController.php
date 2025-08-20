<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use db;

class kategoriController extends Controller
{
    public function index()
    {
        return view('Admin.daftarkategori.list')
            ->with('judul', 'Daftar Produk');
    }

    public function create()
    {
        return view('Admin.daftarkategori.form')
            ->with('judul', 'Form Data Kategori');
    }

    public function store(Request $r)
    {
        $x = array(
            'kode' => $r->kode,
            'nama' => $r->nama,
        );

        $pesan = '';
        $rec = \DB::table('tbkategori')
            ->where('kode', $r->kode)
            ->first();
        if ($rec == null) {

            \DB::table('tbkategori')->insertgetId($x);
        } else {
            $pesan = "Kategori Sudah Terdaftar...";
        }

        return view('Admin.daftarkategori.list')
            ->with('judul', 'Daftar Produk')
            ->with('pesan', $pesan);
    }

    public function update(Request $r)
    {
        $x = array(
            'kode' => $r->kode,
            'nama' => $r->nama,
        );

        \DB::table('tbkategori')
            ->where('kode', $r->kode)
            ->update($x);

        return view('Admin.daftarkategori.list')
            ->with('judul', 'Daftar Produk');
    }

    public function show($id)
    {
        return view('Admin.daftarkategori.edit')
            ->with('judul', 'Form Edit Data Produk')
            ->with('id', $id);
    }

    public function destroy(Request $r)
    {
        \DB::table('tbkategori')
            ->where('id', $r->id)
            ->delete();

        return view('Admin.daftarkategori.list')
            ->with('judul', 'Daftar Produk');
    }
}
