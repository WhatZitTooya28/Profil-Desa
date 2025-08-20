@extends('Admin.include.index1', ['title' => 'Produk'])
@section('content')

<div class="card-box mb-30" style="width: 120rem">
        <div class="pd-20">
            <h4 class="text-blue h4">Daftar Produk Oktaviani Ghina Salsabila</h4><br>
            <td>
                <form action="{{ url('/produk/create') }}">
                    <button type="submit" class="btn btn btn-primary btn-sm">Tambah Data Produk</button>
                </form>
            </td><br>
        
        </div>
        <div class="pb-20">
            <table class="data-table table hover multiple-select-row nowrap">
                <thead>
                    <tr>
                        <th >No</th>
                        <th>Kode Produk</th>
                        <th>Nama Produk</th>
                        <th>Id Satuan</th>
                        <th>Id Kategori</th>
                        <th>Saldo Awal</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Harga Modal</th>
                        <th>Deskripsi</th>
                        <th>Foto</th>
                        <th>Aksi</th>                       
                    </tr>
                </thead>
                
                            <?php
                $rec = DB::table('tbbarang')
                ->get();
                $id = 0;
                foreach ($rec as $key => $value) {
                $id++
                
                ?>
                            <tbody>
                                <tr>
                                    <td>{{ $id }}</td>
                                    <td>{{ $value->kode }}</td>
                                    <td>{{ $value->nama }}</td>
                                    <td>@php
                                        $satuan = DB::table('tbsatuan')
                                            ->where('id', $value->idsatuan)
                                            ->first();
                                        echo $satuan ? $satuan->nama : ' ';
                                    @endphp</td>
                                    <td>@php
                                        $kategori = DB::table('tbkategori')
                                            ->where('id', $value->idkategori)
                                            ->first();
                                        echo $kategori ? $kategori->nama : ' ';
                                    @endphp</td>
                                    <td> {{ $value->saldoawal }}</td>
                                    <td> Rp. {{ number_format($value->hargabeli) }}</td>
                                    <td> Rp. {{ number_format($value->hargajual) }}</td>
                                    <td> Rp. {{ number_format($value->hargamodal) }}</td>
                                    <td>{{ $value->deskripsi }}</td>
                                    <td><img width=" 70px "src="{{ asset('storage/foto/' . $value->foto) }}"
                                            alt="foto">
                                    </td>
                                    <td>
                                        <a href="{{ url('produk/' . $value->id) }}" class="btn btn-outline-success btn-sm"> Edit</a>    
                                    </td>
                                    <td>
                                        <form action="{{ url('produk/' . $value->id) }}" method="post">
                                            <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                                            <input type="hidden" name="id" value="{{ $value->id }}">
                                            {{ method_field('DELETE') }}
                
                                            <button type="submit" onclick="myFunction()" class="btn btn btn-outline-danger btn-sm"> Delete</button>
                                        </form>
                                    </td>
                                    
                                </tr>
                            </tbody>
                            <?php
                }
                ?>
            </table><br>
            <div class="pd-20"> 
                <td>
                    <form action="{{ url('/') }}">
                        <button type="submit" class="btn btn btn-primary btn-sm">Ke Halaman Utama</button>
                    </form>
                </td>
            </div>
        </div>
    
                    <!-- /.card-body -->
        <script>
            function myFunction() {
                alert("Apakah anda yakin ingin menghapus?");
            }
        </script>
</div>
    
@endsection


