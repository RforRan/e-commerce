@extends('layouts.admin.app')

@php
    $isEdit = isset($product) && $product !== null;
    $existingTags = old('tags', $isEdit ? $product->tags->pluck('name')->implode(', ') : '');
    $existingVariants = old('variants', $isEdit
        ? $product->variants->map(fn ($v) => ['size' => $v->size, 'stock' => $v->stock])->toArray()
        : [['size' => '', 'stock' => '']]
    );
@endphp

@section('title', ($isEdit ? 'Edit Product' : 'Add Product') . ' - Roksyn Admin')

@section('content')
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">eCommerce</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.product') }}">Products</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $isEdit ? 'Edit Product' : 'Add Product' }}</li>
            </ol>
        </nav>
    </div>
    <div class="ms-auto">
        <a href="{{ route('admin.product') }}" class="btn btn-light px-3">
            <i class="bi bi-arrow-left me-1"></i>Back to Products
        </a>
    </div>
</div>
<!--end breadcrumb-->

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Please check the form inputs:</strong>
        <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form action="{{ $isEdit ? route('admin.product.update', $product) : route('admin.product.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="mb-4">
                        <h5 class="mb-3">Product Title <span class="text-danger">*</span></h5>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $product?->name) }}" placeholder="write title here...." required>
                    </div>

                    <div class="mb-4">
                        <h5 class="mb-3">Product Description</h5>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                  cols="4" rows="6" placeholder="write a description here..">{{ old('description', $product?->description) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <h5 class="mb-3">Thumbnail Image</h5>
                        <input type="file" name="thumbnail" id="thumbnailInput"
                               class="form-control @error('thumbnail') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        <small class="text-secondary d-block mt-1">Format: JPG, JPEG, PNG, WEBP (Maks. 2MB).</small>

                        <div class="mt-3" id="thumbnailPreviewWrapper" @if(! $isEdit || ! $product?->thumbnail) style="display: none;" @endif>
                            <img id="thumbnailPreview"
                                 src="{{ $isEdit && $product?->thumbnail ? asset('storage/' . $product->thumbnail) : '' }}"
                                 alt="Thumbnail Preview"
                                 class="rounded border"
                                 style="max-height: 150px; object-fit: cover;">
                        </div>
                    </div>

                    <div class="mb-4">
                        <h5 class="mb-3">Gallery Images</h5>
                        <input type="file" name="images[]" id="galleryInput"
                               class="form-control @error('images.*') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple>
                        <small class="text-secondary d-block mt-1">Pilih beberapa gambar tambahan untuk produk (opsional).</small>

                        <div class="d-flex flex-wrap gap-2 mt-3" id="galleryPreview"></div>

                        @if ($isEdit && $product->images->isNotEmpty())
                            <div class="mt-3">
                                <p class="fw-bold mb-2">Existing Gallery Images (centang untuk hapus):</p>
                                <div class="d-flex flex-wrap gap-3">
                                    @foreach ($product->images as $img)
                                        <div class="border rounded p-2 text-center">
                                            <img src="{{ asset('storage/' . $img->image_path) }}" alt="Gallery Image"
                                                 class="rounded d-block mb-2" style="width: 90px; height: 90px; object-fit: cover;">
                                            <div class="form-check d-inline-block">
                                                <input class="form-check-input" type="checkbox" name="remove_images[]"
                                                       value="{{ $img->id }}" id="removeImage{{ $img->id }}">
                                                <label class="form-check-label text-danger small" for="removeImage{{ $img->id }}">Remove</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="mb-2">
                        <h5 class="mb-3">Inventory</h5>
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="regularPrice" class="form-label fw-bold">Regular Price (Rp) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" step="1" min="0" name="regular_price" id="regularPrice"
                                           class="form-control @error('regular_price') is-invalid @enderror"
                                           value="{{ old('regular_price', $product ? (int) $product->regular_price : '') }}" placeholder="150000" required>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="productStock" class="form-label fw-bold">Stock <span class="text-danger">*</span></label>
                                <input type="number" min="0" name="stock" id="productStock"
                                       class="form-control @error('stock') is-invalid @enderror"
                                       value="{{ old('stock', $product?->stock ?? 0) }}" placeholder="Quantity" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card">
                <div class="card-body">
                    @if ($isEdit)
                        <div class="mb-3 d-flex align-items-center justify-content-between">
                            <span class="fw-bold">Current Status:</span>
                            <span class="badge {{ $product->status === 'published' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($product->status) }}
                            </span>
                        </div>
                    @endif
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <a href="{{ route('admin.product') }}" class="btn btn-danger px-3">Discard</a>
                        <button type="submit" name="status" value="draft" class="btn btn-success px-3">Save Draft</button>
                        <button type="submit" name="status" value="published" class="btn btn-primary px-3">{{ $isEdit ? 'Update' : 'Publish' }}</button>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h5 class="mb-3">Organize</h5>
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="AddCategory" class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                            <select class="form-select @error('category_id') is-invalid @enderror" name="category_id" id="AddCategory" required>
                                <option value="" disabled {{ old('category_id', $product?->category_id) ? '' : 'selected' }}>-- Select Category --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ (string) old('category_id', $product?->category_id) === (string) $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="Brand" class="form-label fw-bold">Brand</label>
                            <input type="text" name="brand" class="form-control @error('brand') is-invalid @enderror"
                                   id="Brand" value="{{ old('brand', $product?->brand) }}" placeholder="Brand">
                        </div>
                        <div class="col-12">
                            <label for="Tags" class="form-label fw-bold">Tags</label>
                            <input type="text" name="tags" class="form-control @error('tags') is-invalid @enderror"
                                   id="Tags" value="{{ $existingTags }}" placeholder="Contoh: Casual, Summer, New">
                            <small class="text-secondary">Pisahkan beberapa tag dengan tanda koma (,).</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="mb-0">Variants (Size)</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="addVariantBtn">
                            <i class="bi bi-plus-lg"></i> Add Size
                        </button>
                    </div>

                    <div id="variantsContainer" class="d-flex flex-column gap-2">
                        @foreach ($existingVariants as $index => $variant)
                            <div class="row g-2 align-items-center variant-row">
                                <div class="col-6">
                                    <input type="text" name="variants[{{ $index }}][size]" class="form-control"
                                           value="{{ $variant['size'] ?? '' }}" placeholder="Size (e.g. M, L, XL)">
                                </div>
                                <div class="col-4">
                                    <input type="number" min="0" name="variants[{{ $index }}][stock]" class="form-control"
                                           value="{{ $variant['stock'] ?? '' }}" placeholder="Stock">
                                </div>
                                <div class="col-2 d-grid">
                                    <button type="button" class="btn btn-outline-danger btn-sm remove-variant-btn" title="Remove">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div><!--end row-->
</form>
@endsection

@push('scripts')
<script>
    (function () {
        const thumbnailInput = document.getElementById('thumbnailInput');
        const thumbnailPreview = document.getElementById('thumbnailPreview');
        const thumbnailPreviewWrapper = document.getElementById('thumbnailPreviewWrapper');

        if (thumbnailInput) {
            thumbnailInput.addEventListener('change', function (event) {
                const file = event.target.files[0];
                if (!file) {
                    return;
                }
                const reader = new FileReader();
                reader.onload = function (e) {
                    thumbnailPreview.src = e.target.result;
                    thumbnailPreviewWrapper.style.display = 'block';
                };
                reader.readAsDataURL(file);
            });
        }

        const galleryInput = document.getElementById('galleryInput');
        const galleryPreview = document.getElementById('galleryPreview');

        if (galleryInput) {
            galleryInput.addEventListener('change', function (event) {
                galleryPreview.innerHTML = '';
                Array.from(event.target.files).forEach(function (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'rounded border';
                        img.style.width = '80px';
                        img.style.height = '80px';
                        img.style.objectFit = 'cover';
                        galleryPreview.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                });
            });
        }

        const variantsContainer = document.getElementById('variantsContainer');
        const addVariantBtn = document.getElementById('addVariantBtn');
        let variantIndex = variantsContainer ? variantsContainer.querySelectorAll('.variant-row').length : 0;

        if (addVariantBtn && variantsContainer) {
            addVariantBtn.addEventListener('click', function () {
                const row = document.createElement('div');
                row.className = 'row g-2 align-items-center variant-row';
                row.innerHTML = `
                    <div class="col-6">
                        <input type="text" name="variants[${variantIndex}][size]" class="form-control" placeholder="Size (e.g. M, L, XL)">
                    </div>
                    <div class="col-4">
                        <input type="number" min="0" name="variants[${variantIndex}][stock]" class="form-control" placeholder="Stock">
                    </div>
                    <div class="col-2 d-grid">
                        <button type="button" class="btn btn-outline-danger btn-sm remove-variant-btn" title="Remove">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                `;
                variantsContainer.appendChild(row);
                variantIndex++;
            });

            variantsContainer.addEventListener('click', function (event) {
                const btn = event.target.closest('.remove-variant-btn');
                if (!btn) {
                    return;
                }
                const rows = variantsContainer.querySelectorAll('.variant-row');
                if (rows.length > 1) {
                    btn.closest('.variant-row').remove();
                } else {
                    rows[0].querySelectorAll('input').forEach(input => input.value = '');
                }
            });
        }
    })();
</script>
@endpush
