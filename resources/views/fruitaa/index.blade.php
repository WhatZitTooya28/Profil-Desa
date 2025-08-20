<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Responsive Bootstrap4 Shop Template, Created by Imran Hossain from https://imransdesign.com/">

    <!-- title -->
    <title>
        @isset($title)
            {{ $title }} | Fruitaa
        @endisset
    </title>
    <!-- title end -->

    <!-- favicon -->
    <link rel="shortcut icon" type="image/png" href="assets/img/icon-fruitaa.png">
    <!-- google font -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    <!-- fontawesome -->
    <link rel="stylesheet" href="{{ url('assets/css/all.min.css') }}">
    <!-- bootstrap -->
    <link rel="stylesheet" href="{{ url('assets/bootstrap/css/bootstrap.min.css') }}">
    <!-- owl carousel -->
    <link rel="stylesheet" href="{{ url('assets/css/owl.carousel.css') }}">
    <!-- magnific popup -->
    <link rel="stylesheet" href="{{ url('assets/css/magnific-popup.css') }}">
    <!-- animate css -->
    <link rel="stylesheet" href="{{ url('assets/css/animate.css') }}">
    <!-- mean menu css -->
    <link rel="stylesheet" href="{{ url('assets/css/meanmenu.min.css') }}">
    <!-- main style -->
    <link rel="stylesheet" href="{{ url('assets/css/main.css') }}">
    <!-- responsive -->
    <link rel="stylesheet" href="{{ url('assets/css/responsive.css') }}">

</head>

<body>

    <!--PreLoader-->
    @include('include.preload')
    <!--PreLoader Ends-->

    <!-- header -->
    @include('include.header')
    <!-- end header -->
    {{-- content --}}
    @yield('content')
    {{-- content end --}}

    {{-- footer --}}
    @include('fruitaa.include.footer')
    {{-- footer end --}}

    <!-- jquery -->
    <script src="{{ url('assets/js/jquery-1.11.3.min.js') }}"></script>
    <!-- bootstrap -->
    <script src="{{ url('assets/bootstrap/js/bootstrap.min.js') }}"></script>
    <!-- count down -->
    <script src="{{ url('assets/js/jquery.countdown.js') }}"></script>
    <!-- isotope -->
    <script src="{{ url('assets/js/jquery.isotope-3.0.6.min.js') }}"></script>
    <!-- waypoints -->
    <script src="{{ url('assets/js/waypoints.js') }}"></script>
    <!-- owl carousel -->
    <script src="{{ url('assets/js/owl.carousel.min.js') }}"></script>
    <!-- magnific popup -->
    <script src="{{ url('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <!-- mean menu -->
    <script src="{{ url('assets/js/jquery.meanmenu.min.js') }}"></script>
    <!-- sticker js -->
    <script src="{{ url('assets/js/sticker.js') }}"></script>
    <!-- main js -->
    <script src="{{ url('assets/js/main.js') }}"></script>

</body>

</html>
