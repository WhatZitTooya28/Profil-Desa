@extends('Admin.include.index1', ['title' => 'Pembelian'])
@section('content')
<div><br>
    <h3>Form Input Data Pembelian Oktaviani Ghina Salsabila</h3><br>
    <form action="{{ url('pembelian') }}" method="post" enctype="multipart/form-data">
      @csrf
    <div class="row">
    <div class="col-md-6">

      <div class="card card-danger">
        <div class="card-header">
          <h3 class="card-title">Input Pemasok</h3>
        </div>
        <div class="card-body">
          <div class="form-group">
            <div class="input-group">
              <input type="text" name="nobukti" class="form-control" value="{{$nobukti}}" readonly>
              <input type="date" name="tgl" class="form-control" data-inputmask-alias="datetime" placeholder="Tanggal Beli" data-mask>
            </div>
            <!-- /.input group -->
          </div>
          <!-- /.form group -->

          <div class="form-group">
            <div class="input-group">
              <select id="idpemasok" class="form-control" name="idpemasok" required>
                <?php
                $pemasok = DB::table('tbpemasok')->get();
                $tbpemasok = 0;
                ?>
                @foreach ($pemasok as $key)
                    <?php
                    if ($tbpemasok == $key->id) {
                        echo "<option selected = 'selected' value='" . $key->id . "'>" . $key->nama . '</option>';
                    } else {
                        echo "<option value='" . $key->id . "'>" . $key->nama . '</option>';
                    }
                    ?>
                @endforeach()

            </select></div>
            <!-- /.input group -->
          </div>

          <div class="form-group">
            <div class="input-group">
              <input type="text" name="ket" class="form-control" placeholder="Keterangan">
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
              <div class="input-group date" id="reservationdate" data-target-input="nearest">
                <select id="namabarang" class="form-control" name="namabarang" required>
                  <?php $rec = DB::table('tbbarang')->get(); ?>
                  @foreach ($rec as $key)
                  <option value="{{ $key->id }}" data-harga="{{ $key->hargajual}}">{{ $key->nama }}</option>
                  @endforeach
                </select>
              </div>
          </div>

          <!-- Date and time -->
          <div class="form-group">
            <div class="input-group">
              <input type="text" name="harga" class="form-control" id="harga" placeholder="Harga">
            </div>
            <!-- /.input group -->
          </div>

          <div class="form-group">
              <div class="input-group">
                  <input type="number" name="qty" class="form-control" id="qty" placeholder="Banyaknya"/>
              </div>
          </div>
          <!-- /.form group -->
          <!-- Date range -->
          <!-- /.form group -->

          <!-- Date and time range -->
          <!-- /.form group -->
        </div>
      </div><br>
      <!-- /.card --> 
    </div class="pd-20">
      <button class="btn btn btn-primary btn-sm">Simpan</button>
    </div>
    </form>
</div><br><br>


<h1>Validation</h1><br>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- jquery validation -->
          <div class="card card-primary">
            <div class="card-body table-responsive p-0">
              <table class="table table-hover text-nowrap">
                  <thead>
                      <tr>
                          <th>Nama Barang</th>
                          <th>Harga</th>
                          <th>Banyaknya</th>
                          <th>Sub Total</th>  
                          <th>Delete</th>
                      </tr>
                  </thead>
                  <tbody>
                  <?php
          $rec = DB::table('beli')
        ->leftJoin('tbpemasok', 'tbpemasok.id', '=', 'beli.idpemasok')
        ->leftJoin('tbbarang', 'tbbarang.id', '=', 'beli.namabarang')
        ->select('beli.nobukti', 'beli.tgl', 'beli.ket', 'beli.harga', 'beli.qty as qty', 'beli.subtotal as subtotal',
        'tbpemasok.nama',
        // 'tbmutasi.harga as harga',
        'tbbarang.nama as namabarang', 'tbbarang.foto as foto')
        ->groupBy('beli.nobukti', 'beli.tgl', 'beli.ket', 'beli.harga', 'beli.qty', 'beli.subtotal',
        // 'tbmutasi.harga',
        'tbpemasok.nama', 'tbbarang.nama', 'tbbarang.foto', 'tbbarang.nama')
        ->where('nobukti', $nobukti)
        ->get();  
        // dd($rec);
            
            foreach ($rec as $key => $value) {
                
    
            ?>
                            
                                <tr>
                                    <td>{{ $value->namabarang }}</td>
                                    <td> Rp. {{ number_format($value->harga) }}</td>
                                    <td>{{ $value->qty }}</td>    
                                    <td> Rp. {{ number_format($value->subtotal) }}</td>
                                    <td>
                                        <form action="{{ url('deletebeli/' . $value->nobukti) }}" method="post">
                                            <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                                            <input type="hidden" name="id" value="{{ $value->nobukti }}">
                                            {{ method_field('DELETE') }}

                                            <button class="btn btn btn-primary btn-sm" >Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            
                            <?php
        }
        ?>
        </tbody>
              </table>
            </div>
          </div>
          <!-- /.card -->
          </div>
        <!--/.col (left) -->
        <!-- right column -->
        <!--/.col (right) -->
      </div>
      <!-- /.row -->
</div>
@endsection