@extends('fruitaa.index')
@section('content')
    <!-- breadcrumb-section -->
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <p>See more Details</p>
                        <h1>Single Product</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end breadcrumb section -->

    <!-- single product -->
    <?php
    $data = DB::table('tbbarang')
    ->leftjoin('tbsatuan', 'tbsatuan.id', '=', 'tbbarang.idsatuan')
    ->leftjoin('tbkategori', 'tbkategori.id', '=', 'tbbarang.idkategori')
    ->leftjoin('vsaldoakhir', 'vsaldoakhir.id', '=', 'tbbarang.id')
    ->select('tbbarang.*', 'tbsatuan.nama as namasatuan', 'tbkategori.nama as namakate', 'vsaldoakhir.saldoakhir as saldoakhir')
    ->where('tbbarang.id', $id)->first();
    // dd($data);
    ?>
    <div class="single-product mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-md-5">
                    <div class="single-product-img">
                        <img src="{{ asset('storage/foto/' . $data->foto) }}" alt="">
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="single-product-content">
                        <h3>{{ $data->nama }}</h3>
                        <p class="single-product-pricing"><span>{{ $data->namasatuan }}</span> Rp.
                            {{ number_format($data->hargajual, 2) }} </p>
                        <p>{{ $data->deskripsi }}</p>
                        <div class="single-product-form">
                            <form action="{{ route('addtocart', ['id' => $data->id]) }}" method="POST">
                                @csrf
                                <input type="number" name="quantity" id="quantity" min="1" value="1"><br>
                                <button type="submit" class="btn btn-success"> Add to Cart</button>
                            </form>
                            <p>Stok : {{ $data->saldoakhir }}</p>
                            <p><strong>Categories: </strong>{{ $data->namakate }}</p>
                        </div>  
                        <h4>Share:</h4>
                        <ul class="product-share">
                            <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href=""><i class="fab fa-twitter"></i></a></li>
                            <li><a href=""><i class="fab fa-instagram"></i></a></li>
                            <li><a href=""><i class="fab fa-linkedin"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end single product -->
@endsection
