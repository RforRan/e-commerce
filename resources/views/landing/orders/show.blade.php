@extends('layouts.landing.app')

@section('title', 'Order ' . $order->order_number . ' - FashStore')

@section('content')
    <!-- Breadcrumb Section Begin -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text product-more">
                        <a href="{{ route('landing.index') }}"><i class="fa fa-home"></i> Home</a>
                        <a href="{{ route('landing.orders.index') }}">My Orders</a>
                        <span>{{ $order->order_number }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section End -->

    <section class="shopping-cart spad">
        <div class="container">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <div>
                            <h4 class="mb-1 font-weight-bold">Order #{{ $order->order_number }}</h4>
                            <small class="text-muted">Dibuat pada {{ $order->created_at?->format('d M Y, H:i') }}</small>
                        </div>
                        <span class="badge {{ $order->landing_badge_class }} p-2 text-uppercase">Status: {{ $order->status_label }}</span>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="font-weight-bold mb-2">Informasi Penerima</h6>
                            <p class="mb-1"><strong>Nama:</strong> {{ $order->recipient_name }}</p>
                            <p class="mb-1"><strong>Email:</strong> {{ $order->recipient_email }}</p>
                            <p class="mb-0"><strong>No. HP:</strong> {{ $order->recipient_phone }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="font-weight-bold mb-2">Alamat Pengiriman</h6>
                            <p class="mb-1">{{ $order->shipping_address }}</p>
                            <p class="mb-1">{{ $order->city }} {{ $order->postal_code }}</p>
                            @if ($order->notes)
                                <p class="mb-0 text-muted"><strong>Catatan:</strong> {{ $order->notes }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h5 class="font-weight-bold mb-3">Rincian Produk</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Produk</th>
                                    <th>Ukuran</th>
                                    <th>Harga Satuan</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td>{{ $item->product_name }}</td>
                                        <td>{{ $item->size ?: '-' }}</td>
                                        <td>{{ $item->formatted_unit_price }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ $item->formatted_subtotal }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-right">Total Pesanan</th>
                                    <th>{{ $order->formatted_total }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="mt-4 d-flex justify-content-between">
                        <a href="{{ route('landing.orders.index') }}" class="btn btn-outline-dark">Semua Pesanan</a>
                        <a href="{{ route('landing.shop') }}" class="primary-btn">Lanjut Belanja</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
