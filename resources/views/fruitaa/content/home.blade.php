@extends ('fruitaa.index', ['title' => 'Buah Segar Pilihan'])
@section('content')
    <!-- hero area -->
    <div class="hero-area hero-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 offset-lg-2 text-center">
                    <div class="hero-text">
                        <div class="hero-text-tablecell">
                            <p class="subtitle">Fresh & Organic</p>
                            <h1>Delicious Seasonal Fruits</h1>
                            <div class="hero-btns">
                                <a href="{{ url('shop') }}" class="boxed-btn">Fruit Collection</a>
                                <a href="{{ url('contact') }}" class="bordered-btn">Contact Us</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end hero area -->

    <!-- features list section -->
    <div class="list-section pt-80 pb-80">
        <div class="container">

            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="list-box d-flex align-items-center">
                        <div class="list-icon">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <div class="content">
                            <h3>Free Shipping</h3>
                            <p>Minimal pembelian Rp.50.000</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="list-box d-flex align-items-center">
                        <div class="list-icon">
                            <i class="fas fa-phone-volume"></i>
                        </div>
                        <div class="content">
                            <h3>24/7 Support</h3>
                            <p>Dapat dihubungi setiap hari selama jam kerja</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="list-box d-flex justify-content-start align-items-center">
                        <div class="list-icon">
                            <i class="fas fa-sync"></i>
                        </div>
                        <div class="content">
                            <h3>Refund</h3>
                            <p>Bisa refund selama 3 hari kerja!</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- end features list section -->

    <!-- product section -->
    <div class="product-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">Our</span> Products</h3>
                        <p>Kami menjual produk produk berkualitas dengan harga yang terjangkau.
                            Buah segar yang dipetik langsung dari perkebunan milik kami.
                        </p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6 text-center">
                    <div class="single-product-item">
                        <div class="product-image">
                            <img src="assets/img/products/product-img-1.jpg" alt="">
                        </div>
                        <h3>Strawberry</h3>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 text-center">
                    <div class="single-product-item">
                        <div class="product-image">
                            <img src="assets/img/products/product-img-2.jpg" alt="">
                        </div>
                        <h3>Berry</h3>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0 text-center">
                    <div class="single-product-item">
                        <div class="product-image">
                            <img src="assets/img/products/product-img-3.jpg" alt="">
                        </div>
                        <h3>Lemon</h3>
                    </div>
                </div>
                <a href="{{ url('shop') }}" class="cart-btn" style="text-align: center"><i
                        class="fas fa-shopping-cart"></i> See More </a>
            </div>
        </div>
    </div>
    <!-- end product section -->

    <!-- cart banner section -->
    <section class="cart-banner pt-100 pb-100">
        <div class="container">
            <div class="row clearfix">
                <!--Image Column-->
                <div class="image-column col-lg-6">
                    <div class="image">
                        <div class="price-box">
                            <div class="inner-price">
                                <span class="price">
                                    <strong>30%</strong> <br> off per kg
                                </span>
                            </div>
                        </div>
                        <img src="assets/img/a.jpg" alt="">
                    </div>
                </div>
                <!--Content Column-->
                <div class="content-column col-lg-6">
                    <h3><span class="orange-text">Deal</span> of the month</h3>
                    <h4>Hikan Strwaberry</h4>
                    <div class="text">Quisquam minus maiores repudiandae nobis, minima saepe id, fugit ullam
                        similique! Beatae, minima quisquam molestias facere ea. Perspiciatis unde omnis iste natus error
                        sit voluptatem accusant</div>
                    <!--Countdown Timer-->
                    <div class="time-counter">
                        <div class="time-countdown clearfix" data-countdown="2020/2/01">
                            <div class="counter-column">
                                <div class="inner"><span class="count">00</span>Days</div>
                            </div>
                            <div class="counter-column">
                                <div class="inner"><span class="count">00</span>Hours</div>
                            </div>
                            <div class="counter-column">
                                <div class="inner"><span class="count">00</span>Mins</div>
                            </div>
                            <div class="counter-column">
                                <div class="inner"><span class="count">00</span>Secs</div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ url('cart') }}" class="cart-btn mt-3"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                </div>
            </div>
        </div>
    </section>
    <!-- end cart banner section -->

    <!-- testimonail-section -->
    <div class="testimonail-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1 text-center">
                    <div class="testimonial-sliders">
                        <div class="single-testimonial-slider">
                            <div class="client-avater">
                                <img src="{{ url('assets/img/avaters/ekang.jpg') }}" alt="">
                            </div>
                            <div class="client-meta">
                                <h3>Eka Widiastuti <span>CEO of kaeka&co</span></h3>
                                <p class="testimonial-body">
                                    " Kemarin saya beli disini adminnya ramah tapi saat sampai rumah anggurnya benyek dan
                                    basi, TIDAK AMANAH SEKALI!!! HUH SYEBEUL! "
                                </p>
                                <div class="last-icon">
                                    <i class="fas fa-quote-right"></i>
                                </div>
                            </div>
                        </div>
                        <div class="single-testimonial-slider">
                            <div class="client-avater">
                                <img src="{{ url('assets/img/avaters/okta.jpg') }}" alt="">
                            </div>
                            <div class="client-meta">
                                <h3>Oktaviani Ghina Salsabila <span>CEO of Burger Tita</span></h3>
                                <p class="testimonial-body">
                                    " Buahnya segar segar, adminnya cantik sekalii, p 08 berapa tadi? "
                                </p>
                                <div class="last-icon">
                                    <i class="fas fa-quote-right"></i>
                                </div>
                            </div>
                        </div>
                        <div class="single-testimonial-slider">
                            <div class="client-avater">
                                <img src="{{ url('assets/img/avaters/deha.jpg') }}" alt="">
                            </div>
                            <div class="client-meta">
                                <h3>Fatahillah Dhea Anaqoh <span>CEO of Mother Of Pearl</span></h3>
                                <p class="testimonial-body">
                                    " buahnya enak "
                                </p>
                                <div class="last-icon">
                                    <i class="fas fa-quote-right"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end testimonail-section -->

    <!-- advertisement section -->
    <div class="abt-section mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <div class="abt-bg">
                        <a href="https://www.youtube.com/watch?v=_ZSuyl3BZHY" class="video-play-btn popup-youtube"><i
                                class="fas fa-play"></i></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12">
                    <div class="abt-text">
                        <p class="top-sub">Since Year 1945</p>
                        <h2>We are <span class="orange-text">Fruitaa</span></h2>
                        <p>Fruitaa adalah perusahaan yang berdedikasi untuk menyediakan buah-buahan segar
                            berkualitas tinggi kepada pelanggan kami. Sejak didirikan pada tahun 1945,
                            kami telah menjadi salah satu penyedia terkemuka di industri buah di wilayah ini.
                            Kualitas, keberlanjutan, dan kepuasan pelanggan adalah nilai inti yang kami junjung tinggi.</p>
                        <p>Fruitaa menawarkan berbagai macam buah-buahan segar, mulai dari buah-buahan tropis
                            hingga buah-buahan musiman lokal. Kami memastikan bahwa setiap buah yang kami jual memiliki
                            kualitas terbaik dan dipanen dengan tanggung jawab lingkungan.</p>
                        <a href="{{ url('about') }}" class="boxed-btn mt-4">know more</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end advertisement section -->

    <!-- shop banner -->
    <section class="shop-banner">
        <div class="container">
            <h3>December sale is on! <br> with big <span class="orange-text">Discount...</span></h3>
            <div class="sale-percent"><span>Sale! <br> Upto</span>50% <span>off</span></div>
            <a href="{{ url('shop') }}" class="cart-btn btn-lg">Shop Now</a>
        </div>
    </section>
    <!-- end shop banner -->
@endsection
