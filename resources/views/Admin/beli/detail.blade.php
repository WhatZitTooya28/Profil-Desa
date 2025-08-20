@extends('Admin.include.index1', ['title' => 'Detail Pembelian'])
@section('content')

<div class="card-box mb-30" style="width: 65rem">
    <div class="pd-20">
        <h4 class="text-blue h4">Detail Pembelian Oktaviani Ghina Salsabila</h4><br>
    </div>
    <div class="pb-20">
        <table class="data-table table hover multiple-select-row nowrap">
            <thead>
                <tr>
                    <th>No Bukti</th>
                    <th>Nama Barang</th>
                    <th>Banyaknya</th>
                    <th>Harga</th>
                    <th>Sub total</th>                     
                    <th></th>                     
                </tr>
            </thead>
                        <tbody>
                            @foreach ($rec as $value)
                                <tr>
                                    <td>{{ $value->nobukti }}</td>
                                    <td>{{ $value->namabarang }}</td>
                                    <td>{{ $value->qty }}</td>
                                    <td>Rp. {{number_format($value->harga) }}</td>
                                    <td>Rp. {{number_format($value->totalharga) }}</td>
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
