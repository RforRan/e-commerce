@extends('layouts.landing.app')

@section('title', 'Shopping Cart - FashStore')

@section('content')
    <!-- Breadcrumb Section Begin -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text product-more">
                        <a href="{{ route('landing.index') }}"><i class="fa fa-home"></i> Home</a>
                        <a href="{{ route('landing.shop') }}">Shop</a>
                        <span>Shopping Cart</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section End -->

    <!-- Shopping Cart Section Begin -->
    <section class="shopping-cart spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    @if ($cartItems->isEmpty())
                        <div class="text-center py-5">
                            <h4 class="mb-3">Keranjang belanja Anda masih kosong.</h4>
                            <a href="{{ route('landing.shop') }}" class="primary-btn">Mulai Belanja</a>
                        </div>
                    @else
                        <form id="updateCartForm" action="{{ route('landing.cart.update') }}" method="POST">
                            @csrf
                            @method('PATCH')
                        </form>

                        <div class="cart-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th class="p-name">Product Name</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th><i class="ti-close"></i></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cartItems as $item)
                                        <tr>
                                            <td class="cart-pic {{ $loop->first ? 'first-row' : '' }}">
                                                <a href="{{ route('landing.product.show', $item->product) }}">
                                                    <img src="{{ $item->product->thumbnail_url }}" alt="{{ $item->product->name }}" style="width: 100px; height: 100px; object-fit: contain;">
                                                </a>
                                            </td>
                                            <td class="cart-title {{ $loop->first ? 'first-row' : '' }}">
                                                <a href="{{ route('landing.product.show', $item->product) }}">
                                                    <h5>{{ $item->product->name }}</h5>
                                                </a>
                                                @if ($item->size)
                                                    <small class="text-muted">Size: {{ $item->size }}</small>
                                                @endif
                                            </td>
                                            <td class="p-price {{ $loop->first ? 'first-row' : '' }}">{{ $item->product->formatted_price }}</td>
                                            <td class="qua-col {{ $loop->first ? 'first-row' : '' }}">
                                                <div class="quantity">
                                                    <div class="pro-qty">
                                                        <input type="text" form="updateCartForm" name="quantities[{{ $item->id }}]" value="{{ $item->quantity }}">
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="total-price {{ $loop->first ? 'first-row' : '' }}">{{ $item->formatted_subtotal }}</td>
                                            <td class="close-td {{ $loop->first ? 'first-row' : '' }}">
                                                <form action="{{ route('landing.cart.destroy', $item) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="border-0 bg-transparent p-0" style="cursor: pointer;" title="Hapus Item">
                                                        <i class="ti-close"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="row">
                            <div class="col-lg-4">
                                <div class="cart-buttons">
                                    <a href="{{ route('landing.shop') }}" class="primary-btn continue-shop">Continue shopping</a>
                                    <button type="submit" form="updateCartForm" class="primary-btn up-cart border-0" style="cursor: pointer;">Update cart</button>
                                </div>
                            </div>
                            <div class="col-lg-4 offset-lg-4">
                                <div class="proceed-checkout">
                                    <ul>
                                        <li class="subtotal">Subtotal <span>{{ $formattedSubtotal }}</span></li>
                                        <li class="cart-total">Total <span>{{ $formattedSubtotal }}</span></li>
                                    </ul>
                                    <a href="{{ route('landing.checkout') }}" class="proceed-btn">PROCEED TO CHECK OUT</a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
    <!-- Shopping Cart Section End -->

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
