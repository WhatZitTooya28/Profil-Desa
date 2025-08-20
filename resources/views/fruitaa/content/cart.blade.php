@extends('fruitaa.index', ['title' => 'Halaman Checkout'])
@section('content')
    <!-- breadcrumb-section -->
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <p>Fresh and Organic</p>
                        <h1>Cart</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end breadcrumb section -->

    <!-- cart -->
    <div class="cart-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-12">
                    <div class="cart-table-wrap">
                        <table class="cart-table">
                            <thead class="cart-table-head">
                                <tr class="table-head-row">
                                    <th class="product-remove"></th>
                                    <th class="product-image">Product Image</th>
                                    <th class="product-name">Name</th>
                                    <th class="product-price">Price</th>
                                    <th class="product-quantity">Quantity</th>
                                    <th class="product-total">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                  $no=0;
                  $idpelanggan = auth()->user()->id;
        
        $rec = DB::table('tbcart')
            ->leftJoin('tbbarang', 'tbbarang.id', '=', 'tbcart.idbarang')
            ->leftJoin('tbkategori', 'tbkategori.id', '=', 'tbbarang.idkategori')
            ->leftJoin('tbpelanggan', 'tbpelanggan.id', '=', 'tbcart.idpelanggan')
            ->leftJoin('tbsatuan', 'tbsatuan.id', '=', 'tbbarang.idsatuan')
            ->select('tbcart.*', 'tbbarang.*', 'tbpelanggan.nama as namaPelanggan', 'tbkategori.nama as namaKategori', 'tbsatuan.nama as namaSatuan')
            ->where('tbcart.idpelanggan', $idpelanggan)
           
            ->get();

            $totalHarga = 0;
            foreach ($rec as $key => $value) {
                $totalHarga += $value->qty * $value->hargajual;
            }

                  foreach ($rec as $key => $value) {
                      
                      ?>
                                <tr class="table-body-row">
                                    <td class="product-remove"><a class="btn btn-primary btn-sm"
                                            href="{{ url('cart/' . $value->id) }}"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus produk?')">x</a>
                                    </td>
                                    <td class="product-image"><img src="{{ asset('storage/foto/' . $value->foto) }}"
                                            alt=""></td>
                                    <td class="product-name">{{ $value->nama }}</td>
                                    <td class="product-price">Rp. {{ number_format($value->hargajual) }}</td>
                                    <td class="product-quantity"><input type="number" value="{{ $value->qty }}">
                                    </td>
                                    <td class="product-total">Rp. {{ number_format($value->qty * $value->hargajual) }}</td>
                                </tr>
                                <?php 
                      }
                      ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="total-section">
                        <table class="total-table">
                            <tbody>
                                <tr class="total-data">
                                    <td><strong>Total: Rp. {{ number_format($totalHarga, 0, ',', '.') }} </strong></td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="cart-buttons">
                            <a href="{{ url('checkout') }}" class="boxed-btn black">Check Out</a>
                            <a href="{{ url('shop') }}" class="boxed-btn black">Belanja lagi yuk</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- end cart -->
@endsection
