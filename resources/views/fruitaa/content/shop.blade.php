@extends('fruitaa.index', ['title' => 'Selamat Berbelanja'])
@section('content')
    <!-- breadcrumb-section -->
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <p>Fresh and Organic</p>
                        <h1>Shop</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end breadcrumb section -->

    <!-- products -->
    <div class="product-section mt-150 mb-150">
        <div class="container">

            <div class="row product-lists">
                <?php
                        $data=DB::table('tbbarang')
                            ->leftjoin('tbsatuan','tbsatuan.id','=','tbbarang.idsatuan')
                            ->select('tbbarang.*','tbsatuan.nama as namasatuan')
                            ->get();
                            foreach ($data as $key ) { 
                    ?>
                <div class="col-lg-4 col-md-6 text-center">
                    <div class="single-product-item">
                        <div class="product-image">
                            <a href="{{ url('detail/' . $key->id) }}"><img src="{{ asset('storage/foto/' . $key->foto) }}"
                                    alt=""></a>
                        </div>
                        <h3>{{ $key->nama }}</h3>
                        <p class="product-price"><span>{{ $key->namasatuan }}</span>Rp.
                            {{ number_format($key->hargajual, 2) }} </p>
                        <a href="{{ url('detail/' . $key->id) }}" class="cart-btn"><i class="fas fa-shopping-cart"></i>
                            Detail</a>
                    </div>
                </div>
                <?php
                }
                        ?>
            </div>

            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="pagination-wrap">
                        <ul>
                            <li><a href="#">Prev</a></li>
                            <li><a class="active" href="#">1</a></li>
                            <li><a href="#">2</a></li>
                            <li><a href="#">3</a></li>
                            <li><a href="#">Next</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end products -->
@endsection
