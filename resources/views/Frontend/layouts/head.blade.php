<?php
$about = DB::table('abouts')->select('*')->first();
$stat = DB::table('staticseos')->select('*')->first();
?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @if(isset($product))
        <meta http-equiv="x-ua-compatible" content="ie=edge" />
        <meta name="keywords" content="{{ $product->meta_keyword }}">
        <meta name="description" content="{{ $product->meta_description }}">
        <title>{{ $product->name }} - My Store</title>
        <meta property="og:site_name" content="{{ $product->name }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:type" content="product">
        <meta property="og:title" content="{{ $product->name }}">
        <?php
        $firstImage = null;
        $images = explode('|', $product->image);
        $firstImage = $images[0];
        ?>
        <meta name='og:image' content='{{ asset('/Backend/images/products/'.$firstImage) }}'>
    @elseif(isset($BreadCrumb) && !empty($BreadCrumb->meta_title))
        <meta http-equiv="x-ua-compatible" content="ie=edge" />
        <meta name="keywords" content="{{ $BreadCrumb->meta_keyword }}">
        <meta name="description" content="{{ $BreadCrumb->meta_description }}">
        <title>{{ $BreadCrumb->meta_title }}</title>
        <meta property="og:site_name" content="{{ $BreadCrumb->meta_title }}">
        <meta property="og:url" content="{{ $BreadCrumb->meta_canonical }}">
        <meta property="og:type" content="{{ request()->route()->getName() == 'blogs' ? 'article' : 'website' }}">
        <meta property="og:title" content="{{ $BreadCrumb->meta_title }}">
        <meta name='og:image' content='{{ asset('/Backend/images/about/'.$about->image) }}'>
    @elseif(isset($stat))
        <meta http-equiv="x-ua-compatible" content="ie=edge" />
        <meta name="keywords" content="{{ $stat->meta_keyword }}">
        <meta name="description" content="{{ $stat->meta_description }}">
        <title>{{ $stat->meta_title }}</title>
        <meta property="og:site_name" content="{{ $stat->meta_title }}">
        <meta property="og:url" content="{{ $stat->meta_canonical }}">
        <meta property="og:type" content="{{ request()->route()->getName() == 'blogs' ? 'article' : 'website' }}">
        <meta property="og:title" content="{{ $stat->meta_title }}">
        <meta name='og:image' content='{{ asset('/Backend/images/about/'.$about->image) }}'>
    @endif
    <link rel="shortcut icon" type="image/png" href="{{ asset('/Backend/images/headers/'.$header->image) }}">
    <link href="{{ asset('assets/css/themify-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/flaticon.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/animate.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/owl.carousel.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/owl.theme.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/slick.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/slick-theme.css') }}" rel="stylesheet">
    <!--<link href="{{ asset('assets/css/swiper.min.css') }}" rel="stylesheet">-->
    <link href="{{ asset('assets/css/owl.transitions.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/jquery.fancybox.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/odometer-theme-default.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/sass/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/js/fontawesome.min.js">
    <!-- Replace the old swiper.min.css with: -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">


    <script>
              function validateNumber(input) {
      input.value = input.value.replace(/[^0-9]/g, ''); // Remove any non-numeric characters
    }
    </script>
        
    