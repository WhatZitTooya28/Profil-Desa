@extends('fruitaa.index', ['title' => 'Halaman Checkout'])
@section('content')
    <!-- breadcrumb-section -->
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <p>Fresh and Organic</p>
                        <h1>Check Out Product</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end breadcrumb section -->

    <!-- check out section -->
    <div class="checkout-section mt-150 mb-150">
        <div class="container">
            <form method="POST" action="{{url('prosescheckout')}}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-8">
                        <div class="checkout-accordion-wrap">
                            <div class="accordion" id="accordionExample">
                                <div class="card single-accordion">
                                    <div class="card-header" id="headingOne">
                                        <h5 class="mb-0">
                                            <button class="btn btn-link" type="button" data-toggle="collapse"
                                                data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                                Billing Address
                                            </button>
                                        </h5>
                                    </div>
    
                                    <div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
                                        data-parent="#accordionExample">
                                        <div class="card-body">
                                            <div class="billing-address-form">
                                                <form action="index.html">
                                                    <h6>Nama</h6>
                                                    <p><input type="text" class="form-control" id="c_fname" name="c_fname"
                                                            disabled value="{{ $pelanggan->name }}">
                                                    </p>
                                                    <h6>Alamat</h6>
                                                    <p><input type="text" class="form-control" id="c_address"
                                                            name="c_address" placeholder="Street address" disabled
                                                            value="{{ $pelanggan->alamat }}">
                                                    </p>
                                                    <h6>No Telepon</h6>
                                                    <p><input type="text" class="form-control" id="c_phone" name="c_phone"
                                                            placeholder="Phone Number" disabled value="{{ $pelanggan->nohp }}">
                                                    </p>
                                                    <h6>Bukti Pembayaran</h6>
                                                    <p><input type="file" id="image" name="image"
                                                            placeholder="Bukti Pembayaran">
                                                    </p>
                                                    {{-- <p><textarea name="bill" id="bill" cols="30" rows="10" placeholder="Say Something"></textarea></p> --}}
                                                    <a href="{{ url('checkout') }}" class="cart-btn" style="text-align: center"><i
                                                        class="fas fa-shopping-cart"></i> Ubah Alamat </a>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
    
                        </div>
                    </div>
    
                    <div class="col-lg-4">
                        <div class="order-details-wrap">
                            <table class="order-details">
                                <thead>
                                    <tr>
                                        <th>Your order Details</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody class="order-details-body">
                                    <tr>
                                        <td>Product</td>
                                        <td>Total</td>
                                    </tr>
    
                                    @foreach ($carts as $item)
                                        <tr>
                                            <td>{{ $item->nama }}</td>
                                            <td>Rp. {{ number_format($item->qty * $item->hargajual) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tbody class="checkout-details">
                                    <tr>
                                        <td>Subtotal</td>
                                        <td>Rp. {{ number_format($total, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Total</td>
                                        <td>Rp. {{ number_format($total, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
    
                                    </tr>
                                </tbody>
                            </table>
                            <button type="submit" class="boxed-btn">Place Order</button>
                        </div>
                    </div>
                </div>
                
            </form>
        </div>
    </div>
    <!-- end check out section -->
    <script>
        document.getElementById('submit').addEventListener('click', function() {
        document.getElementById('form').submit();
      });
      </script>
@endsection
