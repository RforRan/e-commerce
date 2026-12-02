@extends('layouts.landing.app')

@section('title', $product->name . ' - Fashi')

@php
    $gallery = collect([$product->thumbnail_url])
        ->merge($product->images->map(fn ($img) => asset('storage/' . $img->image_path)))
        ->unique()
        ->values();
@endphp

@section('content')
<!-- Breadcrumb Section Begin -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text product-more">
                        <a href="{{ route('landing.index') }}"><i class="fa fa-home"></i> Home</a>
                        <a href="{{ route('landing.shop') }}">Shop</a>
                        <span>{{ $product->name }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section End -->

    <!-- Product Shop Section Begin -->
    <section class="product-shop spad page-details">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    @include('landing.partials._shop-sidebar')
                </div>
                <div class="col-lg-9">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="product-pic-zoom" style="aspect-ratio: 4 / 5; background-color: #f8f9fa; border: 1px solid #f0f0f0; overflow: hidden;">
                                <img class="product-big-img" src="{{ $gallery->first() }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; min-width: 0; object-fit: contain; object-position: center;">
                                <div class="zoom-icon">
                                    <i class="fa fa-search-plus"></i>
                                </div>
                            </div>
                            <div class="product-thumbs">
                                <div class="product-thumbs-track ps-slider owl-carousel">
                                    @foreach ($gallery as $index => $imageUrl)
                                        <div class="pt {{ $index === 0 ? 'active' : '' }}" data-imgbigurl="{{ $imageUrl }}" style="aspect-ratio: 1 / 1; background-color: #f8f9fa; border: 1px solid #f0f0f0; overflow: hidden;">
                                            <img src="{{ $imageUrl }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: contain; object-position: center;">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="product-details">
                                @php
                                    $isWishlisted = in_array($product->id, $headerWishlistProductIds ?? [], true);
                                @endphp
                                <div class="pd-title">
                                    <span>{{ $product->category?->name ?? 'Uncategorized' }}</span>
                                    <h3>{{ $product->name }}</h3>
                                    <form action="{{ route('landing.wishlist.toggle', $product) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="heart-icon border-0 bg-transparent p-0" style="cursor: pointer;" title="{{ $isWishlisted ? 'Hapus dari Wishlist' : 'Tambah ke Wishlist' }}">
                                            <i class="{{ $isWishlisted ? 'icon_heart text-danger' : 'icon_heart_alt' }}"></i>
                                        </button>
                                    </form>
                                </div>
                                <div class="pd-desc">
                                    <p>{{ $product->description ?: 'Belum ada deskripsi produk.' }}</p>
                                    <h4>{{ $product->formatted_price }}</h4>
                                </div>

                                <form action="{{ route('landing.cart.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                                    @if ($product->variants->isNotEmpty())
                                        <div class="pd-size-choose">
                                            @foreach ($product->variants as $index => $variant)
                                                @php $variantId = 'pd-size-' . $variant->id; @endphp
                                                <div class="sc-item">
                                                    <input type="radio" name="size" value="{{ $variant->size }}" id="{{ $variantId }}"
                                                           {{ $index === 0 ? 'checked' : '' }}>
                                                    <label for="{{ $variantId }}" class="{{ $index === 0 ? 'active' : '' }}"
                                                           title="Stok: {{ $variant->stock }}">{{ $variant->size }}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    <div class="quantity">
                                        <div class="pro-qty">
                                            <input type="text" name="quantity" value="1">
                                        </div>
                                        <button type="submit" class="primary-btn pd-cart border-0" style="cursor: pointer;">Add To Cart</button>
                                    </div>
                                </form>

                                <ul class="pd-tags">
                                    <li><span>CATEGORIES</span>: {{ $product->category?->name ?? '-' }}</li>
                                    <li><span>BRAND</span>: {{ $product->brand ?: '-' }}</li>
                                    <li><span>STOCK</span>: {{ $product->stock }} tersedia</li>
                                    @if ($product->tags->isNotEmpty())
                                        <li>
                                            <span>TAGS</span>:
                                            @foreach ($product->tags as $tag)
                                                <a href="{{ route('landing.shop', ['tag' => $tag->slug]) }}" class="text-dark">{{ $tag->name }}</a>@if (! $loop->last), @endif
                                            @endforeach
                                        </li>
                                    @endif
                                </ul>

                                <div class="pd-share">
                                    <div class="pd-social">
                                        <a href="#"><i class="ti-facebook"></i></a>
                                        <a href="#"><i class="ti-twitter-alt"></i></a>
                                        <a href="#"><i class="ti-linkedin"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-tab">
                        <div class="tab-item">
                            <ul class="nav" role="tablist">
                                <li>
                                    <a class="active" data-toggle="tab" href="#tab-1" role="tab">DESCRIPTION</a>
                                </li>
                                <li>
                                    <a data-toggle="tab" href="#tab-2" role="tab">SPECIFICATIONS</a>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-item-content">
                            <div class="tab-content">
                                <div class="tab-pane fade-in active" id="tab-1" role="tabpanel">
                                    <div class="product-content">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <h5>Product Description</h5>
                                                <p>{{ $product->description ?: 'Belum ada deskripsi produk.' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="tab-2" role="tabpanel">
                                    <div class="specification-table">
                                        <table>
                                            <tr>
                                                <td class="p-catagory">Price</td>
                                                <td>
                                                    <div class="p-price">{{ $product->formatted_price }}</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="p-catagory">Category</td>
                                                <td>{{ $product->category?->name ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="p-catagory">Brand</td>
                                                <td>{{ $product->brand ?: '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="p-catagory">Availability</td>
                                                <td>
                                                    <div class="p-stock">{{ $product->stock }} in stock</div>
                                                </td>
                                            </tr>
                                            @if ($product->variants->isNotEmpty())
                                                <tr>
                                                    <td class="p-catagory">Available Sizes</td>
                                                    <td>
                                                        <div class="p-size">
                                                            {{ $product->variants->pluck('size')->implode(', ') }}
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Product Shop Section End -->

    <!-- Related Products Section Begin -->
    @if ($relatedProducts->isNotEmpty())
        <div class="related-products spad">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title">
                            <h2>Related Products</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    @foreach ($relatedProducts as $related)
                        <div class="col-lg-3 col-sm-6">
                            @include('landing.partials._product-card', ['product' => $related])
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
    <!-- Related Products Section End -->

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
