@extends('Admin.include.index1', ['title' => 'Kategori'])
@section('content')

<div class="card-box mb-30" style="width: 70rem">
    <div class="pd-20">
        <h4 class="text-blue h4">Daftar Kategori Oktaviani Ghina Salsabila</h4><br>
        <td>
            <form action="{{ url('/kategori/create') }}">
                <button type="submit" class="btn btn btn-primary btn-sm">Tambah Data Kategori</button>
            </form>
        </td><br>
    
    </div>
    <div class="pb-20">
        <table class="data-table table hover multiple-select-row nowrap">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Kategori</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            
            <?php
            $rec = DB::table('tbkategori')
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

                                            <button type="submit" onclick="myFunction()" class="btn btn btn-outline-danger btn-sm">
                                                <i class="fas fa-trash-alt"></i> Delete</button>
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
