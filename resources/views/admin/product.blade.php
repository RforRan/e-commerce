@extends('layouts.admin.app')

@section('title', 'Products - Roksyn Admin')

@section('content')
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">eCommerce</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Products</li>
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

<div class="product-count d-flex align-items-center gap-3 gap-lg-4 mb-4 fw-bold flex-wrap font-text1">
    <a href="{{ route('admin.product') }}" class="{{ ! request('status') ? 'text-primary' : '' }}">
        <span class="me-1">All</span><span class="text-secondary">({{ $counts['all'] }})</span>
    </a>
    <a href="{{ route('admin.product', ['status' => 'published']) }}" class="{{ request('status') === 'published' ? 'text-primary' : '' }}">
        <span class="me-1">Published</span><span class="text-secondary">({{ $counts['published'] }})</span>
    </a>
    <a href="{{ route('admin.product', ['status' => 'draft']) }}" class="{{ request('status') === 'draft' ? 'text-primary' : '' }}">
        <span class="me-1">Drafts</span><span class="text-secondary">({{ $counts['draft'] }})</span>
    </a>
</div>

<form action="{{ route('admin.product') }}" method="GET" class="row g-3 align-items-center">
    @if (request('status'))
        <input type="hidden" name="status" value="{{ request('status') }}">
    @endif
    <div class="col-auto">
        <div class="position-relative">
            <input class="form-control px-5" type="search" name="search" value="{{ request('search') }}" placeholder="Search Products">
            <span class="material-symbols-outlined position-absolute ms-3 translate-middle-y start-0 top-50 fs-5">search</span>
        </div>
    </div>
    <div class="col-auto flex-grow-1">
        <div class="d-flex flex-wrap gap-2">
            <select name="category_id" class="form-select w-auto" onchange="this.form.submit()">
                <option value="">All Categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <select name="brand" class="form-select w-auto" onchange="this.form.submit()">
                <option value="">All Brands</option>
                @foreach ($brands as $brand)
                    <option value="{{ $brand }}" {{ request('brand') === $brand ? 'selected' : '' }}>
                        {{ $brand }}
                    </option>
                @endforeach
            </select>

            @if (request()->hasAny(['search', 'category_id', 'brand', 'status']))
                <a href="{{ route('admin.product') }}" class="btn btn-light border">Reset</a>
            @endif
        </div>
    </div>
    <div class="col-auto">
        <div class="d-flex align-items-center gap-2 justify-content-lg-end">
            <a href="{{ route('admin.add-product') }}" class="btn btn-primary px-4">
                <i class="bi bi-plus-lg me-2"></i>Add Product
            </a>
        </div>
    </div>
</form><!--end row-->

<div class="card mt-4">
    <div class="card-body">
        <div class="product-table">
            <div class="table-responsive white-space-nowrap">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Category</th>
                            <th>Stock &amp; Variants</th>
                            <th>Tags</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="product-box">
                                            @if ($product->thumbnail)
                                                <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="{{ $product->name }}" style="object-fit: cover;">
                                            @else
                                                <img src="{{ asset('admin/images/products/01.webp') }}" alt="{{ $product->name }}" style="object-fit: cover;">
                                            @endif
                                        </div>
                                        <div class="product-info">
                                            <a href="{{ route('admin.product.edit', $product) }}" class="product-title">{{ $product->name }}</a>
                                            <p class="mb-0 product-category">Brand : {{ $product->brand ?: '-' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $product->formatted_price }}</td>
                                <td>{{ $product->category?->name ?? '-' }}</td>
                                <td>
                                    <span class="fw-bold">{{ $product->stock }}</span>
                                    @if ($product->variants->isNotEmpty())
                                        <div class="d-flex flex-wrap gap-1 mt-1">
                                            @foreach ($product->variants as $variant)
                                                <span class="badge bg-light text-dark border">{{ $variant->size }}: {{ $variant->stock }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="product-tags">
                                        @forelse ($product->tags as $tag)
                                            <span class="btn-tags">{{ $tag->name }}</span>
                                        @empty
                                            <span class="text-secondary">-</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td>
                                    <span class="badge {{ $product->status === 'published' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ ucfirst($product->status) }}
                                    </span>
                                </td>
                                <td>{{ $product->created_at?->format('M d, Y H:i') }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light border dropdown-toggle dropdown-toggle-nocaret" type="button" data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('admin.product.edit', $product) }}">
                                                    <i class="bi bi-pencil-square me-2"></i>Edit
                                                </a>
                                            </li>
                                            <li>
                                                <form action="{{ route('admin.product.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="bi bi-trash me-2"></i>Delete
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-secondary">
                                    Belum ada produk. <a href="{{ route('admin.add-product') }}">Tambah produk pertama</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($products->hasPages())
                <div class="mt-3">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
