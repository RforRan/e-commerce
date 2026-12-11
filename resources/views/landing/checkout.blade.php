@extends('layouts.landing.app')

@section('title', 'Checkout - FashStore')

@section('content')
    <!-- Breadcrumb Section Begin -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text product-more">
                        <a href="{{ route('landing.index') }}"><i class="fa fa-home"></i> Home</a>
                        <a href="{{ route('landing.cart') }}">Shopping Cart</a>
                        <span>Check Out</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section End -->

    <!-- Checkout Section Begin -->
    <section class="checkout-section spad">
        <div class="container">
            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="mb-0 pl-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('landing.checkout.store') }}" method="POST" class="checkout-form">
                @csrf
                <div class="row">
                    <div class="col-lg-6">
                        <h4>Shipping &amp; Billing Details</h4>
                        <div class="row">
                            <div class="col-lg-12">
                                <label for="recipient_name">Recipient Full Name<span>*</span></label>
                                <input type="text" id="recipient_name" name="recipient_name"
                                       value="{{ old('recipient_name', $user->name) }}" required>
                            </div>
                            <div class="col-lg-6">
                                <label for="recipient_email">Email Address<span>*</span></label>
                                <input type="email" id="recipient_email" name="recipient_email"
                                       value="{{ old('recipient_email', $user->email) }}" required>
                            </div>
                            <div class="col-lg-6">
                                <label for="recipient_phone">Phone<span>*</span></label>
                                <input type="text" id="recipient_phone" name="recipient_phone"
                                       value="{{ old('recipient_phone', $user->phone) }}" placeholder="+628..." required>
                            </div>
                            <div class="col-lg-12">
                                <label for="shipping_address">Street Address<span>*</span></label>
                                <input type="text" id="shipping_address" name="shipping_address"
                                       value="{{ old('shipping_address', $user->shipping_address) }}" placeholder="Nama jalan, nomor rumah, RT/RW" required>
                            </div>
                            <div class="col-lg-6">
                                <label for="city">Town / City<span>*</span></label>
                                <input type="text" id="city" name="city"
                                       value="{{ old('city', $user->city) }}" placeholder="Semarang" required>
                            </div>
                            <div class="col-lg-6">
                                <label for="postal_code">Postcode / ZIP (optional)</label>
                                <input type="text" id="postal_code" name="postal_code"
                                       value="{{ old('postal_code', $user->postal_code) }}">
                            </div>
                            <div class="col-lg-12">
                                <label for="notes">Order Notes (optional)</label>
                                <input type="text" id="notes" name="notes"
                                       value="{{ old('notes') }}" placeholder="Catatan pengiriman (opsional)">
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="place-order">
                            <h4>Your Order</h4>
                            <div class="order-total">
                                <ul class="order-table">
                                    <li>Product <span>Total</span></li>
                                    @foreach ($cartItems as $item)
                                        <li class="fw-normal">
                                            {{ $item->product->name }}
                                            @if ($item->size) ({{ $item->size }}) @endif
                                            x {{ $item->quantity }}
                                            <span>{{ $item->formatted_subtotal }}</span>
                                        </li>
                                    @endforeach
                                    <li class="fw-normal">Subtotal <span>{{ $formattedSubtotal }}</span></li>
                                    <li class="total-price">Total <span>{{ $formattedSubtotal }}</span></li>
                                </ul>

                                <p class="text-muted small mb-4">
                                    Pesanan dibuat dengan status <strong>Pending</strong>. Setelah klik <em>Place Order</em>, Anda dapat langsung membayar lewat <strong>Midtrans Sandbox</strong> (QRIS, DANA, GoPay, Virtual Account).
                                </p>

                                <div class="order-btn">
                                    <button type="submit" class="site-btn place-btn">Place Order</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
    <!-- Checkout Section End -->
@endsection
