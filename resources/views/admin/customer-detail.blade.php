@extends('layouts.admin.app')

@section('title', $user->name . ' - Customer Details - Roksyn Admin')

@section('content')
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">eCommerce</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.customers') }}">Customers</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $user->name }}</li>
            </ol>
        </nav>
    </div>
    <div class="ms-auto">
        <a href="{{ route('admin.customers') }}" class="btn btn-light px-4">
            <i class="bi bi-arrow-left me-2"></i>Back to Customers
        </a>
    </div>
</div>
<!--end breadcrumb-->

<div class="row g-3 mb-3">
    <div class="col-12 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-center border-bottom pb-3 mb-3">
                    <img src="{{ asset('admin/images/avatars/01.png') }}" alt="{{ $user->name }}" class="rounded-circle mb-2" width="80" height="80">
                    <h5 class="mb-1 fw-bold">{{ $user->name }}</h5>
                    <p class="mb-0 text-secondary">{{ $user->email }}</p>
                    <small class="text-secondary">Terdaftar sejak {{ $user->created_at?->format('d M Y') }}</small>
                </div>

                <div class="mb-2 d-flex justify-content-between">
                    <span class="text-secondary">No. HP</span>
                    <span class="fw-semibold">{{ $user->phone ?: '-' }}</span>
                </div>
                <div class="mb-2 d-flex justify-content-between">
                    <span class="text-secondary">Kota</span>
                    <span class="fw-semibold">{{ $user->city ?: '-' }}</span>
                </div>
                <div class="mb-2 d-flex justify-content-between">
                    <span class="text-secondary">Kode Pos</span>
                    <span class="fw-semibold">{{ $user->postal_code ?: '-' }}</span>
                </div>
                <div class="mt-3 pt-2 border-top">
                    <span class="text-secondary d-block mb-1">Alamat Pengiriman Tersimpan</span>
                    <p class="mb-0 fw-semibold">{{ $user->shipping_address ?: 'Belum diisi.' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="row row-cols-1 row-cols-sm-3 g-3 mb-3">
            <div class="col">
                <div class="card border-0 border-start border-success border-4 h-100">
                    <div class="card-body">
                        <p class="mb-1 text-secondary">Total Belanja</p>
                        <h5 class="mb-0 text-success fw-bold">{{ $formattedTotalSpent }}</h5>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card border-0 border-start border-primary border-4 h-100">
                    <div class="card-body">
                        <p class="mb-1 text-secondary">Total Pesanan</p>
                        <h5 class="mb-0 text-primary fw-bold">{{ $user->orders_count }} order</h5>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card border-0 border-start border-warning border-4 h-100">
                    <div class="card-body">
                        <p class="mb-1 text-secondary">Wishlist / Cart</p>
                        <h5 class="mb-0 text-warning fw-bold">{{ $user->wishlists_count }} / {{ $user->cart_items_count }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-transparent">
                <h6 class="mb-0 fw-bold">Riwayat Pesanan Customer ({{ $user->orders_count }})</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive white-space-nowrap">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Order Number</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Order Status</th>
                                <th>Payment</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.order.show', $order) }}" class="fw-bold">#{{ $order->order_number }}</a>
                                    </td>
                                    <td>{{ $order->items_count }} item</td>
                                    <td class="fw-bold">{{ $order->formatted_total }}</td>
                                    <td>
                                        <span class="lable-table rounded border font-text2 fw-bold {{ $order->admin_badge_class }}">
                                            {{ $order->status_label }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="lable-table rounded border font-text2 fw-bold {{ $order->admin_payment_badge_class }}">
                                            {{ $order->payment_status_label }}
                                        </span>
                                    </td>
                                    <td>{{ $order->created_at?->format('d M Y, H:i') }}</td>
                                    <td>
                                        <a href="{{ route('admin.order.show', $order) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-secondary">Customer ini belum memiliki pesanan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($orders->hasPages())
                    <div class="mt-3">
                        {{ $orders->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
