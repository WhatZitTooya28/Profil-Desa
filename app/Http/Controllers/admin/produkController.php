<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use db;

class produkController extends Controller
{


    public function index()
    {
        return view('Admin.daftarproduk.list')
            ->with('judul', 'Daftar Produk');
    }

    public function create()
    {
        return view('Admin.daftarproduk.form')
            ->with('judul', 'Form Data Produk');
    }

    public function store(Request $r)
    {
        $x = array(
            'kode' => $r->kode,
            'nama' => $r->nama,
            'idsatuan' => $r->idsatuan,
            'idkategori' => $r->idkategori,
            'saldoawal' => $r->saldoawal,
            'hargabeli' => $r->hargabeli,
            'hargajual' => $r->hargajual,
            'hargamodal' => $r->hargamodal,
            'deskripsi' => $r->deskripsi,
            'foto' => $r->foto,
        );

        // Cek apakah file foto diunggah
        if ($r->hasFile('foto')) {
            // Validasi file foto
            $r->validate([
                'foto' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            // Ambil file foto yang diunggah
            $foto = $r->file('foto');

            // Tentukan nama unik untuk file foto
            $namaFoto = time() . '.' . $foto->getClientOriginalExtension();

            // Pindahkan file foto ke direktori penyimpanan
            $foto->storeAs('public/foto', $namaFoto);

            // Simpan nama file foto ke dalam array $x
            $x['foto'] = $namaFoto;
        }


        $pesan = '';
        $rec = \DB::table('tbbarang')
            ->where('kode', $r->kode)
            ->first();
        if ($rec == null) {

            \DB::table('tbbarang')->insertgetId($x);
        } else {
            $pesan = "Produk Sudah Terdaftar...";
        }

        return view('Admin.daftarproduk.list')
            ->with('judul', 'Daftar Produk')
            ->with('pesan', $pesan);
    }

    public function update(Request $r)
    {
        $x = array(
            'kode' => $r->kode,
            'nama' => $r->nama,
            'idsatuan' => $r->idsatuan,
            'idkategori' => $r->idkategori,
            'saldoawal' => $r->saldoawal,
            'hargabeli' => $r->hargabeli,
            'hargajual' => $r->hargajual,
            'hargamodal' => $r->hargamodal,
            'deskripsi' => $r->deskripsi,
            'foto' => $r->foto,
        );

        if ($r->hasFile('foto')) {
            // Validasi file foto
            $r->validate([
                'foto' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            // Ambil file foto yang diunggah
            $foto = $r->file('foto');

            // Tentukan nama unik untuk file foto
            $namaFoto = time() . '.' . $foto->getClientOriginalExtension();

            // Pindahkan file foto ke direktori penyimpanan
            $foto->storeAs('public/foto', $namaFoto);

            // Simpan nama file foto ke dalam array $x
            $x['foto'] = $namaFoto;
        }

        \DB::table('tbbarang')
            ->where('kode', $r->kode)
            ->update($x);

        return view('Admin.daftarproduk.list')
            ->with('judul', 'Daftar Produk');
    }

    public function show($id)
    {
        $produk = \DB::table('tbbarang')->find($id);
        $satuan = \DB::table('tbsatuan')->get();
        $kategori = \DB::table('tbkategori')->get();

        return view('Admin.daftarproduk.edit', compact('produk', 'satuan', 'kategori'))
            ->with('judul', 'Form Edit Data Produk')
            ->with('id', $id);
    }

    public function destroy(Request $r)
    {
        \DB::table('tbbarang')
            ->where('id', $r->id)
            ->delete();

        return view('Admin.daftarproduk.list')
            ->with('judul', 'Daftar Produk');
    }
}
