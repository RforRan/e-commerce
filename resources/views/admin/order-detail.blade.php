@extends('layouts.admin.app')

@section('title', 'Order #' . $order->order_number . ' - Roksyn Admin')

@section('content')
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">eCommerce</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.order') }}">Orders</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $order->order_number }}</li>
            </ol>
        </nav>
    </div>
</div>
<!--end breadcrumb-->

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <div class="d-flex flex-lg-row flex-column align-items-start align-items-lg-center justify-content-between gap-3">
            <div class="flex-grow-1">
                <h4 class="fw-bold mb-1">Order #{{ $order->order_number }}</h4>
                <p class="mb-0 text-secondary">
                    Akun Customer: <span class="fw-bold">{{ $order->user?->name ?? '-' }}</span>
                    ({{ $order->user?->email ?? $order->recipient_email }})
                    &bull; {{ $order->created_at?->format('d M Y, H:i') }}
                </p>
            </div>
            <div>
                <a href="{{ route('admin.order') }}" class="btn btn-light px-4">
                    <i class="bi bi-arrow-left me-2"></i>Back to Orders
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg-8 d-flex">
        <div class="card w-100">
            <div class="card-body">
                <h5 class="mb-3 fw-bold">Order Items <span class="fw-light ms-2">({{ $order->items->sum('quantity') }})</span></h5>
                <div class="product-table">
                    <div class="table-responsive white-space-nowrap">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Product Name</th>
                                    <th>Size</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="product-box">
                                                    @if ($item->product?->thumbnail)
                                                        <img src="{{ asset('storage/' . $item->product->thumbnail) }}" alt="{{ $item->product_name }}" style="object-fit: cover;">
                                                    @else
                                                        <img src="{{ asset('admin/images/products/01.webp') }}" alt="{{ $item->product_name }}" style="object-fit: cover;">
                                                    @endif
                                                </div>
                                                <div class="product-info">
                                                    <span class="product-title fw-bold">{{ $item->product_name }}</span>
                                                    @if ($item->product?->brand)
                                                        <p class="mb-0 product-category">Brand : {{ $item->product->brand }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $item->size ?: '-' }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ $item->formatted_unit_price }}</td>
                                        <td class="fw-bold">{{ $item->formatted_subtotal }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between border-top pt-3 mt-2">
                    <p class="mb-0 fw-bold">Items subtotal :</p>
                    <p class="mb-0 fw-bold">{{ $order->formatted_total }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4 d-flex">
        <div class="w-100">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4 fw-bold">Summary</h4>
                    <div>
                        <div class="d-flex justify-content-between mb-2">
                            <p class="fw-semi-bold mb-0">Total Item :</p>
                            <p class="fw-semi-bold mb-0">{{ $order->items->sum('quantity') }} item</p>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <p class="fw-semi-bold mb-0">Status Saat Ini :</p>
                            <span class="lable-table rounded border font-text2 fw-bold {{ $order->admin_badge_class }}">
                                {{ $order->status_label }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <p class="fw-semi-bold mb-0">Pembayaran :</p>
                            <span class="lable-table rounded border font-text2 fw-bold {{ $order->admin_payment_badge_class }}">
                                {{ $order->payment_status_label }}
                            </span>
                        </div>
                        @if ($order->payment_method)
                            <div class="d-flex justify-content-between mb-2">
                                <p class="fw-semi-bold mb-0">Metode Bayar :</p>
                                <p class="fw-semi-bold mb-0 text-uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</p>
                            </div>
                        @endif
                        @if ($order->paid_at)
                            <div class="d-flex justify-content-between mb-2">
                                <p class="fw-semi-bold mb-0">Dibayar Pada :</p>
                                <p class="fw-semi-bold mb-0">{{ $order->paid_at->format('d M Y, H:i') }}</p>
                            </div>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between border-top pt-3 mt-3">
                        <h5 class="mb-0 fw-bold">Total :</h5>
                        <h5 class="mb-0 fw-bold">{{ $order->formatted_total }}</h5>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-3 fw-bold">Order Status</h4>
                    <form action="{{ route('admin.order.update-status', $order) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label for="orderStatusSelect" class="form-label">Ubah Status Pesanan</label>
                            <select name="status" id="orderStatusSelect" class="form-select @error('status') is-invalid @enderror">
                                @foreach ($statuses as $statusKey => $statusLabel)
                                    <option value="{{ $statusKey }}" {{ $order->status === $statusKey ? 'selected' : '' }}>
                                        {{ $statusLabel }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-secondary d-block mt-2">
                                Memilih <strong>Cancelled</strong> akan otomatis mengembalikan stok produk ke inventori.
                            </small>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Update Status</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div><!--end row-->

<h5 class="fw-bold mb-3">Shipping &amp; Recipient Details</h5>
<div class="card">
    <div class="card-body">
        <div class="row g-3 row-cols-1 row-cols-lg-4">
            <div class="col">
                <div class="d-flex align-items-start gap-3 border p-3 rounded h-100">
                    <div class="detail-icon fs-5">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <div class="detail-info">
                        <p class="fw-bold mb-1">Recipient Name</p>
                        <p class="mb-0">{{ $order->recipient_name }}</p>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="d-flex align-items-start gap-3 border p-3 rounded h-100">
                    <div class="detail-icon fs-5">
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                    <div class="detail-info">
                        <h6 class="fw-bold mb-1">Email</h6>
                        <p class="mb-0">{{ $order->recipient_email }}</p>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="d-flex align-items-start gap-3 border p-3 rounded h-100">
                    <div class="detail-icon fs-5">
                        <i class="bi bi-telephone-fill"></i>
                    </div>
                    <div class="detail-info">
                        <h6 class="fw-bold mb-1">Phone</h6>
                        <p class="mb-0">{{ $order->recipient_phone }}</p>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="d-flex align-items-start gap-3 border p-3 rounded h-100">
                    <div class="detail-icon fs-5">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>
                    <div class="detail-info">
                        <h6 class="fw-bold mb-1">Order Date</h6>
                        <p class="mb-0">{{ $order->created_at?->format('d M Y, H:i') }}</p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="d-flex align-items-start gap-3 border p-3 rounded h-100">
                    <div class="detail-icon fs-5">
                        <i class="bi bi-house-door-fill"></i>
                    </div>
                    <div class="detail-info">
                        <h6 class="fw-bold mb-1">Shipping Address</h6>
                        <p class="mb-0">{{ $order->shipping_address }}, {{ $order->city }} {{ $order->postal_code }}</p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="d-flex align-items-start gap-3 border p-3 rounded h-100">
                    <div class="detail-icon fs-5">
                        <i class="bi bi-chat-left-text-fill"></i>
                    </div>
                    <div class="detail-info">
                        <h6 class="fw-bold mb-1">Order Notes</h6>
                        <p class="mb-0">{{ $order->notes ?: '-' }}</p>
                    </div>
                </div>
            </div>
        </div><!--end row-->
    </div>
</div>
@endsection
