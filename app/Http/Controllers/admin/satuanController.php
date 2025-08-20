<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use db;

class satuanController extends Controller
{
    public function index()
    {
        return view('Admin.daftarsatuan.list')
            ->with('judul', 'Daftar Satuan');
    }

    public function create()
    {
        return view('Admin.daftarsatuan.form')
            ->with('judul', 'Form Data Satuan');
    }

    public function store(Request $r)
    {
        $x = array(
            'kode' => $r->kode,
            'nama' => $r->nama,
        );

        $pesan = '';
        $rec = \DB::table('tbsatuan')
            ->where('kode', $r->kode)
            ->first();
        if ($rec == null) {

            \DB::table('tbsatuan')->insertgetId($x);
        } else {
            $pesan = "Satuan Sudah Terdaftar...";
        }

        return view('Admin.daftarsatuan.list')
            ->with('judul', 'Daftar Satuan')
            ->with('pesan', $pesan);
    }

    public function update(Request $r)
    {
        $x = array(
            'kode' => $r->kode,
            'nama' => $r->nama,
        );

        \DB::table('tbsatuan')
            ->where('kode', $r->kode)
            ->update($x);

        return view('Admin.daftarsatuan.list')
            ->with('judul', 'Daftar Satuan');
    }

    public function show($id)
    {
        return view('Admin.daftarsatuan.edit')
            ->with('judul', 'Form Edit Data Satuan')
            ->with('id', $id);
    }

    public function destroy(Request $r)
    {
        \DB::table('tbsatuan')
            ->where('id', $r->id)
            ->delete();

        return view('Admin.daftarsatuan.list')
            ->with('judul', 'Daftar Satuan');
    }
}
