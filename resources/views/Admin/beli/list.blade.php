@extends('Admin.include.index1', ['title' => 'Pembelian'])
@section('content')

<div class="card-box mb-30" style="width: 90rem">
    <div class="pd-20">
        <h4 class="text-blue h4">Daftar Pembelian Oktaviani Ghina Salsabila</h4><br>
        <td>
            <form action="{{ url('/pembelian/create') }}">
                <button type="submit" class="btn btn btn-primary btn-sm">Tambah Data Pembelian</button>
            </form>
        </td><br>
    
    </div>
    <div class="pb-20">
        <table class="data-table table hover multiple-select-row nowrap">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No Bukti</th>
                    <th>Pemasok</th>
                    <th>Tanggal Pembelian</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>                
                </tr>
            </thead>
            <?php
            $rec = DB::table('beli')
->leftJoin('tbpemasok', 'tbpemasok.id', '=', 'beli.idpemasok')
->leftJoin('tbbarang', 'tbbarang.id', '=', 'beli.namabarang')
->select('beli.id', 'beli.nobukti', 'beli.tgl', 'beli.ket', 'beli.harga', 'beli.qty as qty', 'beli.subtotal as subtotal',
'tbpemasok.nama as namapemasok',
// 'tbmutasi.harga as harga',
'tbbarang.nama as namabarang', 'tbbarang.foto as foto')
->groupBy('beli.id','beli.nobukti', 'beli.tgl', 'beli.ket', 'beli.harga', 'beli.qty', 'beli.subtotal',
// 'tbmutasi.harga',
'tbpemasok.nama', 'tbbarang.nama', 'tbbarang.foto', 'tbbarang.nama')
->get();  

        // DD($rec);
    $id = 0;
    foreach ($rec as $key => $value) {
        $id++

    ?>
                    <tbody>
                        <tr>
                            <td>{{ $id }}</td>
                            <td>{{ $value->nobukti }}</td>
                            <td>{{$value->namapemasok}}</td>    
                            <td>{{ $value->tgl }}</td>
                            <td>{{ $value->ket }}</td>
                            <td>
                                <a href="{{ route('detail.beli', ['nobukti' => $value->nobukti]) }}" class="btn btn-outline-success btn-sm"> Detail</a>
                            </td>
                            <td>
                                <a href="{{ url('deletebeli/' . $value->id) }}" onclick="return confirm('Anda yakin ingin menghapus?')" class="btn btn btn-outline-danger btn-sm"> Hapus</a>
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
