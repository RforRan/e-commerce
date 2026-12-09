@extends('layouts.landing.app')

@section('title', 'My Account - FashStore')

@section('content')
    <!-- Breadcrumb Section Begin -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text product-more">
                        <a href="{{ route('landing.index') }}"><i class="fa fa-home"></i> Home</a>
                        <span>My Account</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section End -->

    <section class="spad">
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

            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light border mb-3"
                                     style="width: 72px; height: 72px;">
                                    <i class="fa fa-user fa-2x text-dark"></i>
                                </div>
                                <h5 class="font-weight-bold mb-1">{{ $user->name }}</h5>
                                <p class="text-muted small mb-0">{{ $user->email }}</p>
                            </div>

                            <hr>

                            <div class="list-group list-group-flush">
                                <a href="{{ route('landing.orders.index') }}"
                                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0">
                                    <span><i class="fa fa-shopping-bag mr-2"></i>My Orders</span>
                                    <span class="badge badge-warning badge-pill">{{ $user->orders_count }}</span>
                                </a>
                                <a href="{{ route('landing.wishlist') }}"
                                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0">
                                    <span><i class="fa fa-heart mr-2"></i>Wishlist</span>
                                    <span class="badge badge-dark badge-pill">{{ $user->wishlists_count }}</span>
                                </a>
                                <a href="{{ route('landing.cart') }}"
                                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0">
                                    <span><i class="fa fa-shopping-cart mr-2"></i>Shopping Cart</span>
                                    <span class="badge badge-dark badge-pill">{{ $user->cart_items_count }}</span>
                                </a>
                            </div>

                            <form action="{{ route('landing.logout') }}" method="POST" class="mt-3">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-block">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="font-weight-bold mb-3">Profil &amp; Alamat Pengiriman Default</h5>
                            <form action="{{ route('landing.profile.update') }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label for="profileName" class="font-weight-bold">Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" id="profileName" name="name"
                                               class="form-control @error('name') is-invalid @enderror"
                                               value="{{ old('name', $user->name) }}" required>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label for="profileEmail" class="font-weight-bold">Email <span class="text-danger">*</span></label>
                                        <input type="email" id="profileEmail" name="email"
                                               class="form-control @error('email') is-invalid @enderror"
                                               value="{{ old('email', $user->email) }}" required>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label for="profilePhone" class="font-weight-bold">No. HP</label>
                                        <input type="text" id="profilePhone" name="phone"
                                               class="form-control @error('phone') is-invalid @enderror"
                                               value="{{ old('phone', $user->phone) }}" placeholder="+628...">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label for="profileCity" class="font-weight-bold">Kota / Kabupaten</label>
                                        <input type="text" id="profileCity" name="city"
                                               class="form-control @error('city') is-invalid @enderror"
                                               value="{{ old('city', $user->city) }}" placeholder="Semarang">
                                    </div>
                                    <div class="col-md-8 form-group">
                                        <label for="profileAddress" class="font-weight-bold">Alamat Lengkap</label>
                                        <input type="text" id="profileAddress" name="shipping_address"
                                               class="form-control @error('shipping_address') is-invalid @enderror"
                                               value="{{ old('shipping_address', $user->shipping_address) }}" placeholder="Nama jalan, nomor rumah, RT/RW">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label for="profilePostal" class="font-weight-bold">Kode Pos</label>
                                        <input type="text" id="profilePostal" name="postal_code"
                                               class="form-control @error('postal_code') is-invalid @enderror"
                                               value="{{ old('postal_code', $user->postal_code) }}">
                                    </div>
                                </div>

                                <button type="submit" class="site-btn mt-2">Simpan Profil</button>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <h5 class="font-weight-bold mb-3">Ubah Password</h5>
                            <form action="{{ route('landing.profile.password') }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="col-md-12 form-group">
                                        <label for="currentPassword" class="font-weight-bold">Password Saat Ini <span class="text-danger">*</span></label>
                                        <input type="password" id="currentPassword" name="current_password"
                                               class="form-control @error('current_password') is-invalid @enderror" required>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label for="newPassword" class="font-weight-bold">Password Baru <span class="text-danger">*</span></label>
                                        <input type="password" id="newPassword" name="password"
                                               class="form-control @error('password') is-invalid @enderror" required>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label for="confirmPassword" class="font-weight-bold">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                                        <input type="password" id="confirmPassword" name="password_confirmation"
                                               class="form-control" required>
                                    </div>
                                </div>

                                <button type="submit" class="site-btn mt-2">Perbarui Password</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
