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
                        <div class="d-flex flex-wrap" style="gap: 0.5rem;">
                            <span class="badge {{ $order->landing_badge_class }} p-2 text-uppercase">Order: {{ $order->status_label }}</span>
                            <span class="badge {{ $order->landing_payment_badge_class }} p-2 text-uppercase">Payment: {{ $order->payment_status_label }}</span>
                        </div>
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

            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 1rem;">
                        <div>
                            <h5 class="font-weight-bold mb-1">Pembayaran (Midtrans Sandbox)</h5>
                            @if ($order->payment_status === 'paid')
                                <p class="mb-0 text-success">
                                    Lunas{{ $order->payment_method ? ' via ' . strtoupper(str_replace('_', ' ', $order->payment_method)) : '' }}
                                    @if ($order->paid_at)
                                        pada {{ $order->paid_at->format('d M Y, H:i') }}
                                    @endif
                                </p>
                            @elseif ($order->status === 'cancelled')
                                <p class="mb-0 text-danger">Pesanan telah dibatalkan ({{ $order->payment_status_label }}).</p>
                            @else
                                <p class="mb-0 text-muted">
                                    Total tagihan: <strong>{{ $order->formatted_total }}</strong>.
                                    Pilih QRIS, DANA, GoPay, atau Virtual Account pada halaman pembayaran.
                                </p>
                            @endif
                        </div>

                        @if ($order->isPayable())
                            <div class="d-flex flex-wrap align-items-center" style="gap: 0.5rem;">
                                @if ($midtransConfigured)
                                    <form action="{{ route('landing.orders.pay', $order) }}" method="POST" id="pay-form" class="d-inline">
                                        @csrf
                                        <button type="submit" id="pay-now-btn" class="primary-btn border-0">
                                            {{ $order->payment_token ? 'Lanjutkan Pembayaran' : 'Bayar Sekarang' }}
                                        </button>
                                    </form>

                                    @if ($order->payment_url)
                                        <a href="{{ $order->payment_url }}" target="_blank" rel="noopener" class="btn btn-outline-secondary">
                                            Buka Link Bayar
                                        </a>
                                    @endif

                                    <form action="{{ route('landing.orders.payment-sync', $order) }}" method="POST" id="sync-payment-form" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-dark">Cek Status Pembayaran</button>
                                    </form>
                                @else
                                    <span class="text-warning small font-weight-bold">
                                        Isi MIDTRANS_CLIENT_KEY &amp; MIDTRANS_SERVER_KEY di .env untuk mengaktifkan tombol bayar.
                                    </span>
                                @endif
                            </div>
                        @endif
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

@if ($order->isPayable() && $midtransConfigured)
    @push('scripts')
        <script src="{{ $snapJsUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var payForm = document.getElementById('pay-form');
                var payBtn = document.getElementById('pay-now-btn');
                var syncForm = document.getElementById('sync-payment-form');

                if (!payForm || !payBtn) {
                    return;
                }

                payForm.addEventListener('submit', function (event) {
                    if (typeof window.snap === 'undefined') {
                        return;
                    }

                    event.preventDefault();
                    payBtn.disabled = true;

                    fetch(payForm.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': payForm.querySelector('input[name="_token"]').value
                        }
                    })
                    .then(function (response) {
                        return response.json().then(function (data) {
                            return { ok: response.ok, data: data };
                        });
                    })
                    .then(function (result) {
                        if (!result.ok || !result.data.snap_token) {
                            alert(result.data.message || 'Gagal memulai transaksi Midtrans.');
                            payBtn.disabled = false;
                            return;
                        }

                        window.snap.pay(result.data.snap_token, {
                            onSuccess: function () {
                                if (syncForm) {
                                    syncForm.submit();
                                } else {
                                    window.location.reload();
                                }
                            },
                            onPending: function () {
                                if (syncForm) {
                                    syncForm.submit();
                                } else {
                                    window.location.reload();
                                }
                            },
                            onError: function () {
                                alert('Pembayaran gagal diproses. Silakan coba lagi.');
                                payBtn.disabled = false;
                            },
                            onClose: function () {
                                payBtn.disabled = false;
                            }
                        });
                    })
                    .catch(function () {
                        payBtn.disabled = false;
                        payForm.submit();
                    });
                });
            });
        </script>
    @endpush
@endif
