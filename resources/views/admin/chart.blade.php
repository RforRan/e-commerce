@extends('layouts.admin.app')

@section('title', 'Sales Analytics - Roksyn Admin')

@section('content')
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Analytics</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Sales Analytics</li>
            </ol>
        </nav>
    </div>
</div>
<!--end breadcrumb-->

<div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
    <div class="col">
        <div class="card border-0 border-start border-success border-4 h-100">
            <div class="card-body">
                <p class="mb-1 text-secondary">Pendapatan (12 Bulan Terakhir)</p>
                <h4 class="mb-0 text-success fw-bold">{{ $summary['revenue'] }}</h4>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card border-0 border-start border-primary border-4 h-100">
            <div class="card-body">
                <p class="mb-1 text-secondary">Total Order Aktif (12 Bulan)</p>
                <h4 class="mb-0 text-primary fw-bold">{{ $summary['orders'] }} order</h4>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card border-0 border-start border-info border-4 h-100">
            <div class="card-body">
                <p class="mb-1 text-secondary">Rata-Rata Nilai Order</p>
                <h4 class="mb-0 text-info fw-bold">{{ $summary['average'] }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-transparent">
                <h6 class="mb-0 fw-bold">Pendapatan &amp; Jumlah Order Bulanan (12 Bulan Terakhir)</h6>
            </div>
            <div class="card-body">
                <div id="monthlyRevenueChart"></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-transparent">
                <h6 class="mb-0 fw-bold">Distribusi Status Order</h6>
            </div>
            <div class="card-body">
                <div id="orderStatusDonutChart"></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-transparent">
                <h6 class="mb-0 fw-bold">Metode Pembayaran</h6>
            </div>
            <div class="card-body">
                <div id="paymentMethodBarChart"></div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-header bg-transparent">
                <h6 class="mb-0 fw-bold">5 Produk Terlaris (Berdasarkan Qty Terjual)</h6>
            </div>
            <div class="card-body">
                <div id="topProductsBarChart"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('admin/plugins/apex/apexcharts.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var monthly = @json($monthlyTrend);
        var statuses = @json($statusDistribution);
        var payments = @json($paymentDistribution);
        var topProducts = @json($topProducts->map(fn ($p) => [
            'name' => $p->product_name,
            'qty' => (int) $p->total_qty,
        ])->values());

        new ApexCharts(document.querySelector('#monthlyRevenueChart'), {
            chart: { type: 'area', height: 320, toolbar: { show: false } },
            series: [
                { name: 'Pendapatan (Rp)', data: monthly.revenues },
                { name: 'Jumlah Order', data: monthly.orders }
            ],
            xaxis: { categories: monthly.labels },
            yaxis: [
                {
                    title: { text: 'Pendapatan (Rp)' },
                    labels: {
                        formatter: function (v) { return 'Rp ' + Math.round(v).toLocaleString('id-ID'); }
                    }
                },
                {
                    opposite: true,
                    title: { text: 'Order' },
                    labels: { formatter: function (v) { return Math.round(v); } }
                }
            ],
            stroke: { curve: 'smooth', width: [3, 2] },
            dataLabels: { enabled: false },
            colors: ['#198754', '#0d6efd']
        }).render();

        var hasStatuses = statuses.counts.some(function (c) { return c > 0; });
        new ApexCharts(document.querySelector('#orderStatusDonutChart'), {
            chart: { type: 'donut', height: 300 },
            series: hasStatuses ? statuses.counts : [1],
            labels: hasStatuses ? statuses.labels : ['Belum Ada Order'],
            colors: hasStatuses ? ['#ffc107', '#0dcaf0', '#0d6efd', '#198754', '#dc3545'] : ['#6c757d'],
            legend: { position: 'bottom' },
            dataLabels: { enabled: hasStatuses }
        }).render();

        new ApexCharts(document.querySelector('#paymentMethodBarChart'), {
            chart: { type: 'bar', height: 300, toolbar: { show: false } },
            series: [{ name: 'Transaksi', data: payments.counts.length ? payments.counts : [0] }],
            xaxis: { categories: payments.labels.length ? payments.labels : ['Belum Ada Data'] },
            colors: ['#6f42c1'],
            dataLabels: { enabled: true }
        }).render();

        new ApexCharts(document.querySelector('#topProductsBarChart'), {
            chart: { type: 'bar', height: 280, toolbar: { show: false } },
            plotOptions: { bar: { horizontal: true, borderRadius: 4 } },
            series: [{ name: 'Qty Terjual', data: topProducts.length ? topProducts.map(function (p) { return p.qty; }) : [0] }],
            xaxis: { categories: topProducts.length ? topProducts.map(function (p) { return p.name; }) : ['Belum Ada Transaksi'] },
            colors: ['#fd7e14'],
            dataLabels: { enabled: true }
        }).render();
    });
</script>
@endpush
