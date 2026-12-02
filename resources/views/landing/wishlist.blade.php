@extends('layouts.landing.app')

@section('title', 'Wishlist - FashStore')

@section('content')
    <!-- Breadcrumb Section Begin -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text product-more">
                        <a href="{{ route('landing.index') }}"><i class="fa fa-home"></i> Home</a>
                        <a href="{{ route('landing.shop') }}">Shop</a>
                        <span>Wishlist</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section End -->

    <!-- Wishlist Section Begin -->
    <section class="shopping-cart spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    @if ($wishlists->isEmpty())
                        <div class="text-center py-5">
                            <h4 class="mb-3">Wishlist Anda masih kosong.</h4>
                            <a href="{{ route('landing.shop') }}" class="primary-btn">Jelajahi Produk</a>
                        </div>
                    @else
                        <div class="cart-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th class="p-name">Product Name</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Action</th>
                                        <th><i class="ti-close"></i></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($wishlists as $wishlist)
                                        @php $product = $wishlist->product; @endphp
                                        <tr>
                                            <td class="cart-pic {{ $loop->first ? 'first-row' : '' }}">
                                                <a href="{{ route('landing.product.show', $product) }}">
                                                    <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}" style="width: 100px; height: 100px; object-fit: contain;">
                                                </a>
                                            </td>
                                            <td class="cart-title {{ $loop->first ? 'first-row' : '' }}">
                                                <a href="{{ route('landing.product.show', $product) }}">
                                                    <h5>{{ $product->name }}</h5>
                                                </a>
                                                <small class="text-muted">{{ $product->category?->name ?? '-' }}</small>
                                            </td>
                                            <td class="p-price {{ $loop->first ? 'first-row' : '' }}">
                                                {{ $product->formatted_price }}
                                            </td>
                                            <td class="{{ $loop->first ? 'first-row' : '' }}">
                                                {{ $product->stock > 0 ? $product->stock . ' tersedia' : 'Habis' }}
                                            </td>
                                            <td class="{{ $loop->first ? 'first-row' : '' }}">
                                                @if ($product->stock > 0)
                                                    <form action="{{ route('landing.cart.store') }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                        <input type="hidden" name="quantity" value="1">
                                                        <button type="submit" class="primary-btn border-0">Add To Cart</button>
                                                    </form>
                                                @else
                                                    <span class="badge badge-secondary">Stok Habis</span>
                                                @endif
                                            </td>
                                            <td class="close-td {{ $loop->first ? 'first-row' : '' }}">
                                                <form action="{{ route('landing.wishlist.destroy', $wishlist) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="border-0 bg-transparent p-0" style="cursor: pointer;" title="Hapus dari Wishlist">
                                                        <i class="ti-close"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
    <!-- Wishlist Section End -->
@endsection
