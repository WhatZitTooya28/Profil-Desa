@extends('Admin.include.index1', ['title' => 'Input Produk'])
@section('content')
    <div class="pd-20 card-box mb-30">
        <h1 class="text-blue h4">Form Input Data Produk Oktaviani Ghina Salsabila</h1><br>
        <form action="{{ url('produk') }}" method="post" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="{!! csrf_token() !!}">
            <table style="width: 100%">
                <tr>
                    <td><b>Kode Produk</b></td>
                </tr>
                <tr>
                    <td><input type="text" name="kode" class="form-control" placeholder="Tambahkan Kode"></td>
                </tr>
                <tr>
                    <td><b>Nama Produk</b></td>
                </tr>
                <tr>
                    <td><input type="text" name="nama" class="form-control" placeholder="Tambahkan Nama"></td>
                </tr>
                <tr>
                    <td><b>Id Satuan</b></td>
                </tr>
                <tr>
                    <td><select id="idsatuan" class="form-control" name="idsatuan" required>

                            <?php
                            $satuan = DB::table('tbsatuan')->get();
                            $tbsatuan = 0;
                            ?>
                            @foreach ($satuan as $key)
                                <?php
                                if ($tbsatuan == $key->id) {
                                    echo "<option selected = 'selected' value='" . $key->id . "'>" . $key->nama . '</option>';
                                } else {
                                    echo "<option value='" . $key->id . "'>" . $key->nama . '</option>';
                                }
                                ?>
                            @endforeach()

                        </select></td>
                </tr>
                <tr>
                    <td><b>Id Kategori</b></td>
                </tr>
                <tr>
                    <td><select id="idkategori" class="form-control" name="idkategori" required>

                            <?php
                            $kategori = DB::table('tbkategori')->get();
                            $tbkategori = 0;
                            ?>
                            @foreach ($kategori as $key)
                                <?php
                                if ($tbkategori == $key->id) {
                                    echo "<option selected = 'selected' value='" . $key->id . "'>" . $key->nama . '</option>';
                                } else {
                                    echo "<option value='" . $key->id . "'>" . $key->nama . '</option>';
                                }
                                ?>
                            @endforeach()

                        </select>
                    </td>
                </tr>
                <tr>
                    <td><b>Saldo Awal</b></td>
                </tr>
                <tr>
                    <td><input type="text" name="saldoawal" class="form-control" placeholder="Tambahkan Saldo Awal"></td>
                </tr>
                <tr>
                    <td><b>Harga Beli</b></td>
                </tr>
                <tr>
                    <td><input type="text" name="hargabeli" class="form-control" placeholder="Tambahkan Harga Beli"></td>
                </tr>
                <tr>
                    <td><b>Harga Jual</b></td>
                </tr>
                <tr>
                    <td><input type="text" name="hargajual" class="form-control" placeholder="Tambahkan Harga Jual"></td>
                </tr>
                <tr>
                    <td><b>Harga Modal</b></td>
                </tr>
                <tr>
                    <td><input type="text" name="hargamodal" class="form-control" placeholder="Tambahkan Harga Modal">
                    </td>
                </tr>
                <tr>
                    <td><b>Deskripsi</b></td>
                </tr>
                <tr>
                    <td><textarea class="form-control" name="deskripsi"></textarea></td>
                </tr>
                <tr>
                    <td><b>Foto Produk</b></td>
                </tr>
                <tr>
                    <td><input type="file" name="foto" class="form-control"></td>
                </tr>
                <tr>
                    <td><b>Pajang</b></td>
                </tr>
                <tr>
                    <td><select id="pajang" class="form-control" name="pajang" required>
                            <option value="YA">YA</option>
                            <option value="TIDAK">TIDAK</option>
                    </td>
                </tr>
            </table><br><br>
            <button class="btn btn btn-primary btn-sm" type="submit">Simpan</button>
        </form>
    </div>
@endsection
