@extends('admin.layout')

@section('title', 'Kelola Produk — Admin Cemmils')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Kelola Produk</h1>
        <p class="page-subtitle">Tambah, ubah, atau sembunyikan produk dan stok varian.</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-dark">
        <i class="bi bi-plus-lg me-1"></i> Tambah Produk
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Produk</th>
                        <th>Kategori</th>
                        <th>Varian &amp; Stok</th>
                        <th>Status</th>
                        <th class="pe-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="rounded-3 object-fit-cover" style="width:48px;height:48px;">
                                    <div>
                                        <div class="fw-bold">{{ $product->name }}</div>
                                        @if ($product->is_featured)
                                            <span class="badge bg-warning-subtle text-dark">Unggulan</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>{{ $product->category->name }}</td>
                            <td>
                                <div class="fw-semibold">{{ $product->variants->count() }} varian</div>
                                <small class="text-muted">Total stok: {{ $product->variants->sum('stock') }}</small>
                            </td>
                            <td>
                                @if ($product->is_active)
                                    <span class="badge bg-success-subtle text-success">Tampil</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Disembunyikan</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-dark">Edit &amp; Varian</a>
                                <form method="POST" action="{{ route('admin.products.toggle', $product) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">
                                        {{ $product->is_active ? 'Sembunyikan' : 'Tampilkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
