@extends('layouts.landing.app')

@section('title', 'Home - Fashi')

@section('content')
<!-- Hero Section Begin -->
    <section class="hero-section">
        <div class="hero-items owl-carousel">
            <div class="single-hero-items set-bg" data-setbg="{{ asset('landing/img/hero-1.jpg') }}">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-5">
                            <span>Men &amp; Women</span>
                            <h1>New Collection</h1>
                            <p>Temukan koleksi pakaian pria dan wanita pilihan dengan kualitas terbaik dan gaya modern untuk aktivitas sehari-hari.</p>
                            <a href="{{ route('landing.shop') }}" class="primary-btn">Shop Now</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="single-hero-items set-bg" data-setbg="{{ asset('landing/img/hero-2.jpg') }}">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-5">
                            <span>Men &amp; Women</span>
                            <h1>Everyday Style</h1>
                            <p>Tampil percaya diri setiap hari dengan desain minimalis, bahan nyaman, dan pilihan ukuran lengkap.</p>
                            <a href="{{ route('landing.shop') }}" class="primary-btn">Shop Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Hero Section End -->

    <!-- Banner Section Begin -->
    <div class="banner-section spad">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6">
                    <a href="{{ route('landing.shop', ['category' => 'men']) }}" class="single-banner d-block">
                        <img src="{{ asset('landing/img/banner-1.jpg') }}" alt="Men's">
                        <div class="inner-text">
                            <h4>Men’s</h4>
                        </div>
                    </a>
                </div>
                <div class="col-lg-6">
                    <a href="{{ route('landing.shop', ['category' => 'women']) }}" class="single-banner d-block">
                        <img src="{{ asset('landing/img/banner-2.jpg') }}" alt="Women's">
                        <div class="inner-text">
                            <h4>Women’s</h4>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Banner Section End -->

    <!-- Women Banner Section Begin -->
    <section class="women-banner spad">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3">
                    <div class="product-large set-bg" data-setbg="{{ asset('landing/img/products/women-large.jpg') }}">
                        <h2>Women’s</h2>
                        <a href="{{ route('landing.shop', ['category' => 'women']) }}">Discover More</a>
                    </div>
                </div>
                <div class="col-lg-8 offset-lg-1">
                    <div class="filter-control">
                        <ul>
                            <li class="active">Latest Women Collection</li>
                        </ul>
                    </div>
                    @if ($womenProducts->isNotEmpty())
                        <div class="product-slider owl-carousel">
                            @foreach ($womenProducts as $product)
                                @include('landing.partials._product-card', ['product' => $product])
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <p class="text-muted mb-3">Belum ada produk untuk kategori Women.</p>
                            <a href="{{ route('landing.shop') }}" class="primary-btn">Lihat Katalog Shop</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
    <!-- Women Banner Section End -->

    <!-- Man Banner Section Begin -->
    <section class="man-banner spad">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8">
                    <div class="filter-control">
                        <ul>
                            <li class="active">Latest Men Collection</li>
                        </ul>
                    </div>
                    @if ($menProducts->isNotEmpty())
                        <div class="product-slider owl-carousel">
                            @foreach ($menProducts as $product)
                                @include('landing.partials._product-card', ['product' => $product])
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <p class="text-muted mb-3">Belum ada produk untuk kategori Men.</p>
                            <a href="{{ route('landing.shop') }}" class="primary-btn">Lihat Katalog Shop</a>
                        </div>
                    @endif
                </div>
                <div class="col-lg-3 offset-lg-1">
                    <div class="product-large set-bg m-large" data-setbg="{{ asset('landing/img/products/man-large.jpg') }}">
                        <h2>Men’s</h2>
                        <a href="{{ route('landing.shop', ['category' => 'men']) }}">Discover More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Man Banner Section End -->

    <!-- Instagram Section Begin -->
    <div class="instagram-photo">
        <div class="insta-item set-bg" data-setbg="{{ asset('landing/img/insta-1.jpg') }}">
            <div class="inside-text">
                <i class="ti-instagram"></i>
                <h5><a href="#">fash_store</a></h5>
            </div>
        </div>
        <div class="insta-item set-bg" data-setbg="{{ asset('landing/img/insta-2.jpg') }}">
            <div class="inside-text">
                <i class="ti-instagram"></i>
                <h5><a href="#">fash_store</a></h5>
            </div>
        </div>
        <div class="insta-item set-bg" data-setbg="{{ asset('landing/img/insta-3.jpg') }}">
            <div class="inside-text">
                <i class="ti-instagram"></i>
                <h5><a href="#">fash_store</a></h5>
            </div>
        </div>
        <div class="insta-item set-bg" data-setbg="{{ asset('landing/img/insta-4.jpg') }}">
            <div class="inside-text">
                <i class="ti-instagram"></i>
                <h5><a href="#">fash_store</a></h5>
            </div>
        </div>
        <div class="insta-item set-bg" data-setbg="{{ asset('landing/img/insta-5.jpg') }}">
            <div class="inside-text">
                <i class="ti-instagram"></i>
                <h5><a href="#">fash_store</a></h5>
            </div>
        </div>
        <div class="insta-item set-bg" data-setbg="{{ asset('landing/img/insta-6.jpg') }}">
            <div class="inside-text">
                <i class="ti-instagram"></i>
                <h5><a href="#">fash_store</a></h5>
            </div>
        </div>
    </div>
    <!-- Instagram Section End -->
@endsection
