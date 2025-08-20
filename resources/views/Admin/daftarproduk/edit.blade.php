@extends('Admin.include.index1', ['title' => 'Edit Produk'])
@section('content')
    <div>
        <?php
        $rec = \DB::table('tbbarang')->where('id', $id)->first();
        ?>

        <h1 class="text-blue h4">Form Edit Nama Produk Oktaviani Ghina Salsabila</h1><br>
        <form action="{{ url('produk/' . $id) }}" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="{!! csrf_token() !!}">
            <input type="hidden" name="id" value="{{ $id }}">
            {{ method_field('PUT') }}
            <table style="width: 100%">
                <tr>
                    <td><b>Kode Produk</b></td> 
                </tr>
                <tr>
                    <td><input type="text" name="kode" class="form-control" value="{{ $rec->kode }}"></td>
                </tr>
                <tr>
                    <td><b>Nama Produk</b></td>
                </tr>
                <tr>
                    <td><input type="text" name="nama" class="form-control" value="{{ $rec->nama }}"></td>
                </tr>
                <tr>
                    <td><b>Id Satuan</b></td>
                </tr>
                <tr>
                    <td><select id="idsatuan" class="form-control" name="idsatuan" required>
                            @foreach ($satuan as $key)
                                <option value="{{ $key->id }}" {{ $produk->idsatuan == $key->id ? 'selected' : '' }}>
                                    {{ $key->nama }}
                                </option>
                            @endforeach
                        </select></td>
                </tr>
                <tr>
                    <td><b>Id Kategori</b></td>
                </tr>
                <tr>
                    <td><select id="idkategori" class="form-control" name="idkategori" required>
                            @foreach ($kategori as $key)
                                <option value="{{ $key->id }}" {{ $produk->idkategori == $key->id ? 'selected' : '' }}>
                                    {{ $key->nama }}
                                </option>
                            @endforeach
                        </select></td>
                </tr>
                <tr>
                    <td><b>Saldo Awal</b></td>
                </tr>
                <tr>
                    <td><input type="text" name="saldoawal" class="form-control" value="{{ $rec->saldoawal }}"></td>
                </tr>
                <tr>
                    <td><b>Harga Beli</b></td>
                </tr>
                <tr>
                    <td><input type="text" name="hargabeli" class="form-control" value="{{ $rec->hargabeli }}"></td>
                </tr>
                <tr>
                    <td><b>Harga Jual</b></td>
                </tr>
                <tr>
                    <td><input type="text" name="hargajual" class="form-control" value="{{ $rec->hargajual }}"></td>
                </tr>
                <tr>
                    <td><b>Harga Modal</b></td>
                </tr>
                <tr>
                    <td><input type="text" name="hargamodal" class="form-control" value="{{ $rec->hargamodal }}"></td>
                </tr>
                <tr>
                    <td><b>Deskripsi</b></td>
                </tr>
                <tr>
                    <td><input type="text" name="deskripsi" class="form-control" value="{{ $rec->deskripsi }}"></td>
                </tr>
                <tr>
                    <td><b>Foto Produk</b></td>
                </tr>
                <tr>
                    <td><input type="file" name="foto" class="form-control" value="{{ $rec->foto }}"></td>
                </tr>
                <td><b>Pajang</b></td>
                </tr>
                <tr>
                    <td><select id="pajang" class="form-control" name="pajang" required>
                            <option value="YA">YA</option>
                            <option value="TIDAK">TIDAK</option>
                    </td>
            </table><br>
            <button class="btn btn btn-primary btn-sm" type="submit">Simpan</button>
        </form>
    </div>
@endsection
