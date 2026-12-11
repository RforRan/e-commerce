@extends('layouts.admin.app')

@section('title', 'Sales Report - Roksyn Admin')

@section('content')
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Reports</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Sales Report</li>
            </ol>
        </nav>
    </div>
    <div class="ms-auto">
        <a href="{{ route('admin.data.export', request()->only(['from', 'to', 'status', 'payment_status'])) }}" class="btn btn-success">
            <i class="bi bi-download me-1"></i>Export CSV
        </a>
    </div>
</div>
<!--end breadcrumb-->

<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('admin.data') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-12 col-md-2">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="from" value="{{ request('from') }}" class="form-control">
            </div>
            <div class="col-12 col-md-2">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="to" value="{{ request('to') }}" class="form-control">
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label">Status Order</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $key => $label)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label">Status Pembayaran</label>
                <select name="payment_status" class="form-select">
                    <option value="">Semua Pembayaran</option>
                    @foreach ($paymentStatuses as $key => $label)
                        <option value="{{ $key }}" {{ request('payment_status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                @if (request()->hasAny(['from', 'to', 'status', 'payment_status']))
                    <a href="{{ route('admin.data') }}" class="btn btn-light border">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="row row-cols-1 row-cols-md-2 g-3 mb-3">
    <div class="col">
        <div class="card border-0 border-start border-primary border-4 h-100">
            <div class="card-body">
                <p class="mb-1 text-secondary">Jumlah Transaksi (Sesuai Filter)</p>
                <h4 class="mb-0 text-primary fw-bold">{{ $totalOrders }} order</h4>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card border-0 border-start border-success border-4 h-100">
            <div class="card-body">
                <p class="mb-1 text-secondary">Total Nilai Order Non-Cancelled</p>
                <h4 class="mb-0 text-success fw-bold">{{ $formattedTotalRevenue }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="salesReportTable" class="table table-striped table-bordered align-middle" style="width:100%">
                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Tanggal</th>
                        <th>Customer</th>
                        <th>Kota</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Order Status</th>
                        <th>Payment</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('admin.order.show', $order) }}" class="fw-bold">#{{ $order->order_number }}</a>
                            </td>
                            <td>{{ $order->created_at?->format('Y-m-d H:i') }}</td>
                            <td>
                                <span class="fw-semibold">{{ $order->recipient_name }}</span>
                                <small class="d-block text-secondary">{{ $order->recipient_email }}</small>
                            </td>
                            <td>{{ $order->city }}</td>
                            <td>{{ $order->items_count }}</td>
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
                                @if ($order->payment_method)
                                    <small class="d-block text-secondary text-uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</small>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('css')
<link href="{{ asset('admin/plugins/datatable/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script src="{{ asset('admin/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('admin/plugins/datatable/js/dataTables.bootstrap5.min.js') }}"></script>
<script>
    $(document).ready(function () {
        $('#salesReportTable').DataTable({
            order: [],
            pageLength: 10
        });
    });
</script>
@endpush
