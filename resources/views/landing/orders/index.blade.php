@extends('layouts.landing.app')

@section('title', 'My Orders - FashStore')

@section('content')
    <!-- Breadcrumb Section Begin -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text product-more">
                        <a href="{{ route('landing.index') }}"><i class="fa fa-home"></i> Home</a>
                        <span>My Orders</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section End -->

    <section class="shopping-cart spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="mb-4 font-weight-bold">Riwayat Pesanan Saya</h4>

                    @if ($orders->isEmpty())
                        <div class="text-center py-5">
                            <h5 class="mb-3">Anda belum memiliki pesanan.</h5>
                            <a href="{{ route('landing.shop') }}" class="primary-btn">Mulai Belanja</a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Order Number</th>
                                        <th>Tanggal</th>
                                        <th>Total Item</th>
                                        <th>Total Harga</th>
                                        <th>Status Order</th>
                                        <th>Pembayaran</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $order)
                                        <tr>
                                            <td class="font-weight-bold">{{ $order->order_number }}</td>
                                            <td>{{ $order->created_at?->format('d M Y, H:i') }}</td>
                                            <td>{{ $order->items_count }} item</td>
                                            <td>{{ $order->formatted_total }}</td>
                                            <td>
                                                <span class="badge {{ $order->landing_badge_class }} text-uppercase">{{ $order->status_label }}</span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $order->landing_payment_badge_class }} text-uppercase">{{ $order->payment_status_label }}</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('landing.orders.show', $order) }}" class="btn btn-sm btn-outline-dark">Detail</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if ($orders->hasPages())
                            <div class="mt-4 d-flex justify-content-center">
                                {{ $orders->links('pagination::bootstrap-4') }}
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
