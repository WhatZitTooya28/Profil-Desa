@extends('Admin.include.index1', ['title' => 'Input Satuan'])
@section('content')
    <div>
        <h1 class="text-blue h4">Form Input Data Satuan Oktaviani Ghina Salsabila</h1>
        <form action="{{ url('satuan') }}" method="post" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="{!! csrf_token() !!}">
            <table style="width: 100%">
                <tr>
                    <td><b>Kode Satuan</b></td>
                </tr>
                <tr>
                    <td><input type="text" name="kode" class="form-control" placeholder="Tambahkan Kode"></td>
                </tr>
                <tr>
                    <td><b>Nama Satuan</b></td>
                </tr>
                <tr>
                    <td><input type="text" name="nama" class="form-control" placeholder="Tambahkan Nama"></td>
                </tr>
            </table><br><br>
            <button class="btn btn btn-primary btn-sm" type="submit">Simpan</button>
        </form>
    </div>
@endsection
