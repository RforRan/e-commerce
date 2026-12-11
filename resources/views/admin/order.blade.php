@extends('layouts.admin.app')

@section('title', 'Orders - Roksyn Admin')

@section('content')
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">eCommerce</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Orders</li>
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

<div class="product-count d-flex align-items-center gap-3 gap-lg-4 mb-4 fw-bold flex-wrap font-text1">
    <a href="{{ route('admin.order') }}" class="{{ ! request('status') ? 'text-primary' : '' }}">
        <span class="me-1">All</span><span class="text-secondary">({{ $counts['all'] }})</span>
    </a>
    @foreach ($statuses as $statusKey => $statusLabel)
        <a href="{{ route('admin.order', ['status' => $statusKey]) }}" class="{{ request('status') === $statusKey ? 'text-primary' : '' }}">
            <span class="me-1">{{ $statusLabel }}</span><span class="text-secondary">({{ $counts[$statusKey] ?? 0 }})</span>
        </a>
    @endforeach
</div>

<form action="{{ route('admin.order') }}" method="GET" class="row g-3 align-items-center">
    <div class="col-auto">
        <div class="position-relative">
            <input class="form-control px-5" type="search" name="search" value="{{ request('search') }}" placeholder="Search Order / Customer">
            <span class="material-symbols-outlined position-absolute ms-3 translate-middle-y start-0 top-50 fs-5">search</span>
        </div>
    </div>
    <div class="col-auto flex-grow-1">
        <div class="d-flex flex-wrap gap-2">
            <select name="status" class="form-select w-auto" onchange="this.form.submit()">
                <option value="">All Status</option>
                @foreach ($statuses as $statusKey => $statusLabel)
                    <option value="{{ $statusKey }}" {{ request('status') === $statusKey ? 'selected' : '' }}>
                        {{ $statusLabel }}
                    </option>
                @endforeach
            </select>

            @if (request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.order') }}" class="btn btn-light border">Reset</a>
            @endif
        </div>
    </div>
</form><!--end row-->

<div class="card mt-4">
    <div class="card-body">
        <div class="customer-table">
            <div class="table-responsive white-space-nowrap">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Order Number</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Update Status</th>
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
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold">{{ $order->recipient_name }}</span>
                                        <small class="text-secondary">{{ $order->city }} &bull; {{ $order->recipient_phone }}</small>
                                    </div>
                                </td>
                                <td>{{ $order->items_count }} item</td>
                                <td class="fw-bold">{{ $order->formatted_total }}</td>
                                <td>
                                    <span class="lable-table rounded border font-text2 fw-bold {{ $order->admin_payment_badge_class }}">
                                        {{ $order->payment_status_label }}
                                    </span>
                                    @if ($order->payment_method)
                                        <small class="d-block text-secondary text-uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="lable-table rounded border font-text2 fw-bold {{ $order->admin_badge_class }}">
                                        {{ $order->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <form action="{{ route('admin.order.update-status', $order) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                                            @foreach ($statuses as $statusKey => $statusLabel)
                                                <option value="{{ $statusKey }}" {{ $order->status === $statusKey ? 'selected' : '' }}>
                                                    {{ $statusLabel }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td>{{ $order->created_at?->format('M d, Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.order.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i>Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-secondary">
                                    Belum ada pesanan masuk.
                                </td>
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
@endsection
