@extends('admin.layout')

@section('title', 'Kelola Pesanan — Admin Cemmils')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Kelola Pesanan</h1>
        <p class="page-subtitle">Saring pesanan per status, verifikasi bukti bayar, dan perbarui pengiriman.</p>
    </div>

    <form method="GET" action="{{ route('admin.orders.index') }}" class="d-flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ $search }}" placeholder="No. pesanan / nama..." class="form-control" style="width: 210px;">
        <select name="status" class="form-select" style="width: 200px;">
            <option value="">Semua Status</option>
            @foreach ($statuses as $key => $label)
                <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-dark">Filter</button>
    </form>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No. Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Metode</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="pe-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold">{{ $order->order_number }}</div>
                                <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $order->recipient_name }}</div>
                                <small class="text-muted">{{ $order->recipient_phone }}</small>
                            </td>
                            <td class="small">
                                <div class="fw-semibold">{{ strtoupper($order->payment_method) }}</div>
                                <div class="text-muted">{{ $order->delivery_label }}</div>
                            </td>
                            <td class="fw-bold text-success">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $order->status_label }}</span>
                            </td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-dark">Kelola</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Tidak ada pesanan ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4">
    {{ $orders->links() }}
</div>
@endsection
