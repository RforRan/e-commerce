@extends('layouts.admin.app')

@section('title', 'Dashboard - Roksyn Admin')

@section('content')
<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-3">
    <div class="col">
        <div class="card radius-10 border-0 border-start border-success border-4 h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-1 text-secondary">Total Revenue</p>
                        <h4 class="mb-0 text-success">{{ $formattedRevenue }}</h4>
                        <small class="text-secondary">{{ $paidOrdersCount }} transaksi lunas</small>
                    </div>
                    <div class="ms-auto widget-icon bg-success text-white">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card radius-10 border-0 border-start border-primary border-4 h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-1 text-secondary">Total Orders</p>
                        <h4 class="mb-0 text-primary">{{ $totalOrders }}</h4>
                        <small class="text-secondary">{{ $pendingOrdersCount }} menunggu diproses</small>
                    </div>
                    <div class="ms-auto widget-icon bg-primary text-white">
                        <i class="bi bi-basket2-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card radius-10 border-0 border-start border-danger border-4 h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-1 text-secondary">Published Products</p>
                        <h4 class="mb-0 text-danger">{{ $publishedProductsCount }}</h4>
                        <small class="text-secondary">{{ $lowStockCount }} produk stok &le; 5</small>
                    </div>
                    <div class="ms-auto widget-icon bg-danger text-white">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card radius-10 border-0 border-start border-warning border-4 h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-1 text-secondary">Customers</p>
                        <h4 class="mb-0 text-warning">{{ $totalCustomers }}</h4>
                        <small class="text-secondary">+{{ $newCustomersThisMonth }} bulan ini</small>
                    </div>
                    <div class="ms-auto widget-icon bg-warning text-dark">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header bg-transparent d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold">Revenue &amp; Order Trend (6 Bulan Terakhir)</h6>
                <a href="{{ route('admin.chart') }}" class="btn btn-sm btn-outline-primary">Detail Analytics</a>
            </div>
            <div class="card-body">
                <div id="dashboardSalesChart"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-transparent d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold">Order Status Breakdown</h6>
                <a href="{{ route('admin.order') }}" class="btn btn-sm btn-outline-secondary">All Orders</a>
            </div>
            <div class="card-body">
                <div id="dashboardStatusChart"></div>
            </div>
            <ul class="list-group list-group-flush mb-0">
                @foreach ($statusDistribution['labels'] as $idx => $label)
                    <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent">
                        <span>{{ $label }}</span>
                        <span class="badge bg-primary rounded-pill">{{ $statusDistribution['counts'][$idx] }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-transparent d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold">Top Selling Products</h6>
                <a href="{{ route('admin.data') }}" class="btn btn-sm btn-outline-primary">Sales Report</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Qty Sold</th>
                                <th class="text-end">Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($topProducts as $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item->product_name }}</td>
                                    <td>{{ (int) $item->total_qty }} pcs</td>
                                    <td class="text-end fw-bold">{{ \App\Models\Concerns\FormatsRupiah::formatRupiah($item->total_revenue) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-secondary py-3">Belum ada transaksi produk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-transparent d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold">Low Stock Alert (&le; 5 pcs)</h6>
                <a href="{{ route('admin.product') }}" class="btn btn-sm btn-outline-secondary">Manage Products</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Stock</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($lowStockProducts as $lowProduct)
                                <tr>
                                    <td class="fw-semibold">{{ $lowProduct->name }}</td>
                                    <td>{{ $lowProduct->category?->name ?? '-' }}</td>
                                    <td>
                                        <span class="badge {{ $lowProduct->stock === 0 ? 'bg-danger' : 'bg-warning text-dark' }}">
                                            {{ $lowProduct->stock }} pcs
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.product.edit', $lowProduct) }}" class="btn btn-sm btn-outline-primary">Restock</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-3">Semua stok produk aman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-transparent d-flex align-items-center justify-content-between">
        <h6 class="mb-0 fw-bold">Recent Orders</h6>
        <a href="{{ route('admin.order') }}" class="btn btn-sm btn-primary">Manage Orders</a>
    </div>
    <div class="card-body">
        <div class="customer-table">
            <div class="table-responsive white-space-nowrap">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order Number</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Order Status</th>
                            <th>Payment</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.order.show', $order) }}" class="fw-bold">#{{ $order->order_number }}</a>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold">{{ $order->recipient_name }}</span>
                                        <small class="text-secondary">{{ $order->user?->email ?? $order->recipient_email }}</small>
                                    </div>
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
                                <td>{{ $order->created_at?->format('M d, Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.order.show', $order) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-secondary">Belum ada pesanan masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('admin/plugins/apex/apexcharts.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var trend = @json($monthlyTrend);
        var statusData = @json($statusDistribution);

        new ApexCharts(document.querySelector('#dashboardSalesChart'), {
            chart: { type: 'area', height: 290, toolbar: { show: false } },
            series: [
                { name: 'Revenue (Rp)', data: trend.revenues },
                { name: 'Orders', data: trend.orders }
            ],
            xaxis: { categories: trend.labels },
            yaxis: [
                {
                    title: { text: 'Revenue (Rp)' },
                    labels: {
                        formatter: function (val) {
                            return 'Rp ' + Math.round(val).toLocaleString('id-ID');
                        }
                    }
                },
                {
                    opposite: true,
                    title: { text: 'Orders' },
                    labels: {
                        formatter: function (val) { return Math.round(val); }
                    }
                }
            ],
            stroke: { curve: 'smooth', width: [3, 2] },
            dataLabels: { enabled: false },
            colors: ['#198754', '#0d6efd']
        }).render();

        var hasStatus = statusData.counts.some(function (c) { return c > 0; });
        new ApexCharts(document.querySelector('#dashboardStatusChart'), {
            chart: { type: 'donut', height: 220 },
            series: hasStatus ? statusData.counts : [1],
            labels: hasStatus ? statusData.labels : ['Belum Ada Order'],
            colors: hasStatus ? ['#ffc107', '#0dcaf0', '#0d6efd', '#198754', '#dc3545'] : ['#6c757d'],
            legend: { position: 'bottom' },
            dataLabels: { enabled: hasStatus }
        }).render();
    });
</script>
@endpush
