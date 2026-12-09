@extends('layouts.landing.app')

@section('title', 'Shop - Fashi')

@section('content')
<!-- Breadcrumb Section Begin -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text">
                        <a href="{{ route('landing.index') }}"><i class="fa fa-home"></i> Home</a>
                        <span>Shop</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section End -->

    <!-- Product Shop Section Begin -->
    <section class="product-shop spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-8 order-2 order-lg-1 produts-sidebar-filter">
                    @include('landing.partials._shop-sidebar')
                </div>
                <div class="col-lg-9 order-1 order-lg-2">
                    <div class="product-show-option">
                        <form action="{{ route('landing.shop') }}" method="GET" class="row align-items-center">
                            @foreach (request()->except(['sort', 'per_page', 'page']) as $key => $value)
                                @if (is_array($value))
                                    @foreach ($value as $item)
                                        <input type="hidden" name="{{ $key }}[]" value="{{ $item }}">
                                    @endforeach
                                @else
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endif
                            @endforeach

                            <div class="col-lg-7 col-md-7">
                                <div class="select-option">
                                    <select class="sorting" name="sort" onchange="this.form.submit()">
                                        <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Harga: Terendah</option>
                                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Harga: Tertinggi</option>
                                    </select>
                                    <select class="p-show" name="per_page" onchange="this.form.submit()">
                                        <option value="9" {{ (int) request('per_page', 9) === 9 ? 'selected' : '' }}>Show: 09</option>
                                        <option value="12" {{ (int) request('per_page') === 12 ? 'selected' : '' }}>Show: 12</option>
                                        <option value="24" {{ (int) request('per_page') === 24 ? 'selected' : '' }}>Show: 24</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-5 col-md-5 text-right">
                                <p>Show {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} Of {{ $products->total() }} Product</p>
                            </div>
                        </form>
                    </div>
                    <div class="product-list">
                        <div class="row">
                            @forelse ($products as $product)
                                <div class="col-lg-4 col-sm-6">
                                    @include('landing.partials._product-card', ['product' => $product])
                                </div>
                            @empty
                                <div class="col-12 text-center py-5">
                                    <p class="text-muted mb-3">Belum ada produk yang sesuai dengan filter.</p>
                                    @if (request()->hasAny(['category', 'brands', 'min_price', 'max_price', 'size', 'tag', 'search']))
                                        <a href="{{ route('landing.shop') }}" class="primary-btn">Reset Filter</a>
                                    @endif
                                </div>
                            @endforelse
                        </div>
                    </div>

                    @if ($products->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $products->links('pagination::bootstrap-4') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
    <!-- Product Shop Section End -->

    <!-- Partner Logo Section Begin -->
    <div class="partner-logo">
        <div class="container">
            <div class="logo-carousel owl-carousel">
                <div class="logo-item">
                    <div class="tablecell-inner">
                        <img src="{{ asset('landing/img/logo-carousel/logo-1.png') }}" alt="">
                    </div>
                </div>
                <div class="logo-item">
                    <div class="tablecell-inner">
                        <img src="{{ asset('landing/img/logo-carousel/logo-2.png') }}" alt="">
                    </div>
                </div>
                <div class="logo-item">
                    <div class="tablecell-inner">
                        <img src="{{ asset('landing/img/logo-carousel/logo-3.png') }}" alt="">
                    </div>
                </div>
                <div class="logo-item">
                    <div class="tablecell-inner">
                        <img src="{{ asset('landing/img/logo-carousel/logo-4.png') }}" alt="">
                    </div>
                </div>
                <div class="logo-item">
                    <div class="tablecell-inner">
                        <img src="{{ asset('landing/img/logo-carousel/logo-5.png') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Partner Logo Section End -->
@endsection
