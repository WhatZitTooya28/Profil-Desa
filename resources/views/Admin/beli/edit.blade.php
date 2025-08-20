@extends('Admin.include.index1', ['title' => 'Pembelian'])
@section('content')
<div>
    <?php
    $rec = \DB::table('beli')->where('id', $id)->first();
    ?>

    <h1 class="text-blue h4">Form Edit Data Pembelian Oktaviani Ghina Salsabila</h1><br>
    <form action="{{ url('pembelian/' . $id) }}" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="_token" value="{!! csrf_token() !!}">
        <input type="hidden" name="id" value="{{ $id }}">
        {{ method_field('PUT') }}
    <div class="row">
    <div class="col-md-6">

      <div class="card card-danger">
        <div class="card-header">
          <h3 class="card-title">Input Pemasok</h3>
        </div>
        <div class="card-body">
          <div class="form-group">
            <label>No Bukti :</label>

            <div class="input-group">
              <input type="text" name="nobukti" class="form-control" value="{{ $rec->nobukti }}">
            </div>
            <!-- /.input group -->
          </div>
          <!-- /.form group -->

          <div class="form-group">
            <label>Nama Pemasok :</label>

            <div class="input-group">
                <select id="idpemasok" class="form-control" name="idpemasok" required>
                    @foreach ($pemasok as $key)
                        <option value="{{ $key->id }}" {{ $beli->idpemasok == $key->id ? 'selected' : '' }}>
                            {{ $key->name }}
                        </option>
                    @endforeach
                </select></div>
            <!-- /.input group -->
          </div>

          <div class="form-group">
            <label>Tanggal Beli :</label>
            <div class="input-group">
              <input type="date" name="tgl" class="form-control" data-inputmask-alias="datetime" data-inputmask-inputformat="mm/dd/yyyy" data-mask>
            </div>
            <!-- /.input group -->
          </div>
      
          <div class="form-group">
            <label>Keterangan :</label>

            <div class="input-group">
              <input type="text" name="ket" class="form-control" value="{{ $rec->ket }}">
            </div>
            <!-- /.input group -->
          </div>
          <!-- /.form group -->
        </div>
        <!-- /.card-body -->
      </div>
      <!-- /.card -->
    </div>
    <!-- /.col (left) -->
    <div class="col-md-6">
      <div class="card card-primary">
        <div class="card-header">
          <h3 class="card-title">Input Barang</h3>
        </div>
        <div class="card-body">
          <!-- Date -->
          <div class="form-group">
            <label>Nama Barang :</label>
              <div class="input-group date" id="reservationdate" data-target-input="nearest">
                <select id="namabarang" class="form-control" name="namabarang" required>
                    @foreach ($barang as $key)
                        <option value="{{ $key->id }}" {{ $beli->namabarang == $key->id ? 'selected' : '' }}>
                            {{ $key->nama }}
                        </option>
                    @endforeach
                </select>              </div>
          </div>
          <!-- Date and time -->
          <div class="form-group">
            <label>Banyaknya :</label>
              <div class="input-group date" id="reservationdatetime" data-target-input="nearest">
                  <input type="text" name="qty" class="form-control datetimepicker-input" value="{{ $rec->qty }}" data-target="#reservationdatetime"/>
              </div>
          </div>
          <!-- /.form group -->
          <!-- Date range -->
          <div class="form-group">
            <label>Harga :</label>
      
            <div class="input-group">
              <input type="text" name="harga" class="form-control float-right" value="{{ $rec->harga }}" id="reservation">
            </div>
            <!-- /.input group -->
          </div>
          <!-- /.form group -->

          <!-- Date and time range -->
          <!-- /.form group -->
        </div>
      </div>
      <!-- /.card --> 
    </div> <br>
    <button type="submit">Simpan</button>
  </div>
    </form>
</div>
@endsection