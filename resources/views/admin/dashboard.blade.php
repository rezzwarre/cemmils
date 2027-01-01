@extends('admin.layout')

@section('title', 'Dashboard Admin — Cemmils')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard &amp; Laporan Penjualan</h1>
        <p class="page-subtitle">Pantau pesanan masuk, verifikasi bukti transfer, dan ringkasan penjualan Cemmils.</p>
    </div>
    <form method="GET" action="{{ route('admin.dashboard') }}">
        <select name="period" onchange="this.form.submit()" class="form-select">
            <option value="today" {{ $period === 'today' ? 'selected' : '' }}>Hari Ini</option>
            <option value="week" {{ $period === 'week' ? 'selected' : '' }}>7 Hari Terakhir</option>
            <option value="month" {{ $period === 'month' ? 'selected' : '' }}>Bulan Ini</option>
            <option value="all" {{ $period === 'all' ? 'selected' : '' }}>Semua Waktu</option>
        </select>
    </form>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card alert-green-card h-100">
            <div class="position-relative z-index-2">
                <span class="alert-green-badge">Penjualan Selesai</span>
                <div class="alert-green-date">{{ $completedOrdersCount }} pesanan selesai</div>
                <div class="alert-green-text">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </div>
            <a href="{{ route('admin.orders.index', ['status' => \App\Models\Order::STATUS_COMPLETED]) }}" class="alert-green-link z-index-2">
                <span>Lihat Pesanan Selesai</span>
                <i class="bi bi-arrow-right"></i>
            </a>
            <svg class="alert-green-bg-shape" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g transform="translate(50,50)">
                    <rect x="-6" y="-45" width="12" height="90" rx="6" ry="6" fill="#B4F105" />
                    <rect x="-6" y="-45" width="12" height="90" rx="6" ry="6" fill="#B4F105" transform="rotate(60)" />
                    <rect x="-6" y="-45" width="12" height="90" rx="6" ry="6" fill="#B4F105" transform="rotate(120)" />
                </g>
            </svg>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-stat h-100">
            <div class="card-header">
                <span class="stat-label">Perlu Konfirmasi</span>
                <i class="bi bi-hourglass-split text-warning fs-5"></i>
            </div>
            <div class="stat-value">{{ $pendingConfirmationCount }}</div>
            <div class="mt-2">
                <a href="{{ route('admin.orders.index', ['status' => \App\Models\Order::STATUS_AWAITING_CONFIRMATION]) }}" class="small fw-semibold text-decoration-none">
                    Periksa Bukti / COD &rarr;
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-stat h-100">
            <div class="card-header">
                <span class="stat-label">Sedang Diproses &amp; Produk Aktif</span>
                <i class="bi bi-box-seam text-success fs-5"></i>
            </div>
            <div class="stat-value">{{ $processingCount }} <span class="fs-6 text-muted fw-normal">diproses</span></div>
            <div class="small text-muted mt-2">{{ $activeProductsCount }} produk aktif di katalog</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-transparent border-bottom py-3">
                <h5 class="mb-0 fw-bold">Produk Terlaris</h5>
            </div>
            <div class="card-body">
                @if ($topProducts->isEmpty())
                    <p class="text-muted small mb-0">Belum ada penjualan selesai pada periode ini.</p>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach ($topProducts as $item)
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold">{{ $item->product_name }}</div>
                                    <small class="text-muted">{{ $item->total_qty }} pcs terjual</small>
                                </div>
                                <span class="fw-bold text-success">Rp {{ number_format($item->total_sales, 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header bg-transparent border-bottom py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Pesanan Terbaru</h5>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-dark">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No. Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th class="pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentOrders as $order)
                                <tr>
                                    <td class="ps-4 fw-semibold">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="text-decoration-none">{{ $order->order_number }}</a>
                                    </td>
                                    <td>{{ $order->recipient_name }}</td>
                                    <td class="fw-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                    <td class="pe-4">
                                        <span class="badge bg-light text-dark border">{{ $order->status_label }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
