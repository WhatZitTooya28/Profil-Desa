@extends('Admin.include.index1', ['title' => 'Edit Satuan'])
@section('content')
    <div>
        <?php
        $rec = \DB::table('tbsatuan')->where('id', $id)->first();
        ?>

        <h1 class="text-blue h4">Form Edit Nama Satuan Oktaviani Ghina Salsabila</h1>
        <form action="{{ url('satuan/' . $id) }}" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="{!! csrf_token() !!}">
            <input type="hidden" name="id" value="{{ $id }}">
            {{ method_field('PUT') }}
            <table style="width: 100%">
                <tr>
                    <td><b>Kode Satuan</b></td>
                </tr>
                <tr>
                    <td><input type="text" name="kode" class="form-control" value="{{ $rec->kode }}"></td>
                </tr>
                <tr>
                    <td><b>Nama Satuan</b></td>
                </tr>
                <tr>
                    <td><input type="text" name="nama" class="form-control" value="{{ $rec->nama }}"></td>
                </tr>
            </table><br>
            <button class="btn btn btn-primary btn-sm" type="submit">Simpan</button>
        </form>
    </div>
@endsection
