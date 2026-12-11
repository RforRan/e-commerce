@extends('layouts.admin.app')

@section('title', 'Customers - Roksyn Admin')

@section('content')
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">eCommerce</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Customers</li>
            </ol>
        </nav>
    </div>
    <div class="ms-auto">
        <span class="badge bg-primary fs-6">Total: {{ $totalCustomers }} Customers</span>
    </div>
</div>
<!--end breadcrumb-->

<form action="{{ route('admin.customers') }}" method="GET" class="row g-3 align-items-center">
    <div class="col-auto">
        <div class="position-relative">
            <input class="form-control px-5" type="search" name="search" value="{{ request('search') }}" placeholder="Search Name / Email / City">
            <span class="material-symbols-outlined position-absolute ms-3 translate-middle-y start-0 top-50 fs-5">search</span>
        </div>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Search</button>
        @if (request()->filled('search'))
            <a href="{{ route('admin.customers') }}" class="btn btn-light border ms-1">Reset</a>
        @endif
    </div>
</form>

<div class="card mt-4">
    <div class="card-body">
        <div class="customer-table">
            <div class="table-responsive white-space-nowrap">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Customer</th>
                            <th>Phone</th>
                            <th>City</th>
                            <th>Orders</th>
                            <th>Total Spent</th>
                            <th>Wishlist</th>
                            <th>Joined</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($customers as $customer)
                            <tr>
                                <td>
                                    <div class="d-flex flex-column">
                                        <a href="{{ route('admin.customers.show', $customer) }}" class="fw-bold">{{ $customer->name }}</a>
                                        <small class="text-secondary">{{ $customer->email }}</small>
                                    </div>
                                </td>
                                <td>{{ $customer->phone ?: '-' }}</td>
                                <td>{{ $customer->city ?: '-' }}</td>
                                <td>{{ $customer->orders_count }} order</td>
                                <td class="fw-bold">{{ \App\Models\Concerns\FormatsRupiah::formatRupiah($customer->total_spent ?? 0) }}</td>
                                <td>{{ $customer->wishlists_count }}</td>
                                <td>{{ $customer->created_at?->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i>Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-secondary">
                                    Belum ada customer terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($customers->hasPages())
                <div class="mt-3">
                    {{ $customers->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
