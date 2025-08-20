@extends('Admin.include.index1', ['title' => 'Pemasok'])
@section('content')

<div class="card-box mb-30" style="width: 70rem">
    <div class="pd-20">
        <h4 class="text-blue h4">Daftar Pemasok Oktaviani Ghina Salsabila</h4><br>
        <td>
            <form action="{{ url('/pemasok/create') }}">
                <button type="submit" class="btn btn btn-primary btn-sm">Tambah Data Pemasok</button>
            </form>
        </td><br>
    
    </div>
    <div class="pb-20">
        <table class="data-table table hover multiple-select-row nowrap">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Pemasok</th>
                    <th>Nama Pemasok</th>
                    <th>Alamat Pemasok</th>
                    <th>No HP </th>
                    <th>Aksi</th>
                </tr>
            </thead>
            
            <?php
            $rec = DB::table('tbpemasok')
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
                                    <td>{{ $value->alamat }}</td>
                                    <td>{{ $value->hp }}</td>
                                    <td>
                                        <form action="{{ url('kategori/' . $value->id) }}">
                                            <button type="submit" class="btn btn-outline-success btn-sm"> Edit</button>
                                        </form>
                                    </td>
                                    <td>
                                        <form action="{{ url('kategori/' . $value->id) }}" method="post">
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
