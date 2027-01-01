@extends('admin.layout')

@section('title', 'Kelola Kategori — Admin Cemmils')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Kelola Kategori</h1>
        <p class="page-subtitle">Tambah, ubah urutan, atau hapus kategori produk Cemmils.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-10">
        <form method="POST" action="{{ route('admin.categories.store') }}" class="card p-4 mb-4">
            @csrf
            <h5 class="fw-bold mb-3">Tambah Kategori Baru</h5>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label small fw-semibold">Nama Kategori</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required placeholder="Misal: Makaroni Bantet" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="sort_order" class="form-label small fw-semibold">Urutan Tampil</label>
                    <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="form-control">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-dark w-100">+ Tambah</button>
                </div>
            </div>
            <div>
                <label for="description" class="form-label small fw-semibold">Deskripsi Singkat (Opsional)</label>
                <input id="description" type="text" name="description" value="{{ old('description') }}" placeholder="Deskripsi kategori..." class="form-control">
            </div>
        </form>

        <div class="card">
            <div class="card-header bg-transparent border-bottom py-3">
                <h6 class="mb-0 fw-bold">Daftar Kategori ({{ $categories->count() }})</h6>
            </div>
            <div class="card-body d-flex flex-column gap-3">
                @forelse ($categories as $category)
                    <div class="p-3 rounded-3 bg-light border d-flex flex-wrap align-items-center gap-2">
                        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="row g-2 flex-grow-1 align-items-center">
                            @csrf
                            @method('PUT')
                            <div class="col-md-3">
                                <input type="text" name="name" value="{{ $category->name }}" required class="form-control form-control-sm fw-semibold">
                            </div>
                            <div class="col-md-5">
                                <input type="text" name="description" value="{{ $category->description }}" placeholder="Deskripsi..." class="form-control form-control-sm">
                            </div>
                            <div class="col-6 col-md-2">
                                <input type="number" name="sort_order" value="{{ $category->sort_order }}" min="0" class="form-control form-control-sm">
                            </div>
                            <div class="col-6 col-md-2 d-flex align-items-center justify-content-end gap-2">
                                <small class="text-muted text-nowrap">{{ $category->products_count }} produk</small>
                                <button type="submit" class="btn btn-sm btn-dark">Simpan</button>
                            </div>
                        </form>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" @if ($category->products_count > 0) disabled title="Kategori masih memiliki produk" @endif class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Belum ada kategori.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
