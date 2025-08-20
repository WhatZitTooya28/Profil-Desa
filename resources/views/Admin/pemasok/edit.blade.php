@extends('Admin.include.index', ['title' => 'Edit Pemasok'])
@section('content')
    <div>
        <?php
        $rec = \DB::table('tbpemasok')->where('id', $id)->first();
        ?>

        <h1 class="text-blue h4">Form Edit Nama Pemasok Oktaviani Ghina Salsabila</h1>
        <form action="{{ url('pemasok/' . $id) }}" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="{!! csrf_token() !!}">
            <input type="hidden" name="id" value="{{ $id }}">
            {{ method_field('PUT') }}
            <table style="width: 100%">
                <tr>
                    <td><b>Kode Pemasok</b></td>
                </tr>
                <tr>
                    <td><input type="text" name="kode" class="form-control" value="{{ $rec->kode }}"></td>
                </tr>
                <tr>
                    <td><b>Nama Pemasok</b></td>
                </tr>
                <tr>
                    <td><input type="text" name="nama" class="form-control" value="{{ $rec->nama }}"></td>
                </tr>
                <tr>
                    <td><b>Alamat Pemasok</b></td>
                </tr>
                <tr>
                    <td><input type="text" name="alamat" class="form-control" value="{{ $rec->alamat }}"></td>
                </tr>
                <tr>
                    <td><b>No HP</b></td>
                </tr>
                <tr>
                    <td><input type="text" name="hp" class="form-control" value="{{ $rec->hp }}"></td>
                </tr>
            </table><br>
            <button class="btn btn btn-primary btn-sm" type="submit">Simpan</button>
        </form>
    </div>
@endsection
