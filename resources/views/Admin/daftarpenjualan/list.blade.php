@extends('Admin.include.index1', ['title' => 'Penjualan'])
@section('content')

<div class="card-box mb-30" style="width: 100rem">
    <div class="pd-20">
        <h4 class="text-blue h4">Daftar Penjualan Oktaviani Ghina Salsabila</h4><br>
    </div>
    <div class="pb-20">
        <table class="data-table table hover multiple-select-row nowrap">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No Bukti</th>
                    <th>Tanggal</th>
                    <th>Nama Pelanggan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <?php
                            $rec = DB::table('jual')
                                ->leftjoin('users', 'users.id', '=', 'jual.idpelanggan')
                                ->select('jual.*', 'users.name as namapelanggan')
                                ->get();
                            $id = 0;
                            foreach ($rec as $key => $value) {
                                $id++;
                            ?>
                            <tbody>
                                <tr>
                                    <td>{{ $id }}</td>
                                    <td>{{ $value->nobukti }}</td>
                                    <td>{{ $value->tgl }}</td>
                                    <td>{{ $value->namapelanggan }}</td>
                                    <td>Rp. {{ number_format($value->total) }}</td>
                                    <td>
                                        @if ($value->status =='pending')
                                            pending
                                        @else
                                            success
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ url('update/'.$value->nobukti) }}" method="POST" id="accepted-{{ $value->nobukti }}">
                                            @csrf
                                            <a onclick="event.preventDefault(); document.getElementById('accepted-{{ $value->nobukti }}').submit();">
                                                <button type="submit" class="btn btn-outline-success btn-sm"> Verifikasi</button>
                                            </a>
                                        </form>
                                    </td>
                                    <td>
                                        <form action="{{ url('detailjual'.$value->nobukti) }}" method="GET" id="detail-{{ $value->nobukti }}">
                                            @csrf
                                            <a onclick="event.preventDefault(); document.getElementById('detail-{{ $value->nobukti }}').submit();">
                                                <button type="submit" class="btn btn-outline-success btn-sm"> Detail</button>
                                            </a>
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
