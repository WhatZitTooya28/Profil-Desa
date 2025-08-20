@extends('Admin.include.index1', ['title' => 'Detail Penjualan'])
@section('content')


<div class="card-box mb-30" style="width: 65rem">
    <div class="pd-20">
        <h4 class="text-blue h4">Detail Penjualan Oktaviani Ghina Salsabila</h4><br>
    </div>
    <div class="pb-20">
        <table class="data-table table hover multiple-select-row nowrap">
            <thead>
                <tr>
                    <th>No Bukti</th>
                    <th>Nama Pelanggan</th>
                    <th>Nama Barang</th>
                    <th>Banyaknya</th>
                    <th>Harga</th>
                    <th>Total</th>
                    <th>Foto</th>                     
                    <th></th>                     
                </tr>
            </thead>
                        <tbody>
                            @foreach ($jual as $key => $penjualan)
                                <tr>
                                    <td>{{ $penjualan->nobukti }}</td>
                                    <td>{{ $penjualan->namapelanggan }}</td>
                                    <td>{{ $penjualan->namabarang }}</td>
                                    <td>{{ $penjualan->qty }}</td>
                                    <td>Rp. {{ number_format($penjualan->hargajual) }}</td>
                                    <td>Rp. {{ number_format($penjualan->hargajual*$penjualan->qty) }}</td>
                                    <td><img src="{{ asset('storage/' . str_replace('public/', '', $penjualan->foto)) }}" alt="Foto Barang" width="20px"></td>
                                    <td>Total : Rp. {{ number_format($penjualan->totalharga) }}</td>
                                </tr>
                                @endforeach
                        </tbody>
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
