@extends('layouts.app')

@section('page-title', 'Detail Kategori')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Detail Kategori</h4>
        <small class="text-muted">Informasi lengkap kategori</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Kategori</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Nama</label>
                        <div class="fw-semibold">{{ $category->name }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Warna</label>
                        <div class="d-flex align-items-center">
                            <div style="width: 30px; height: 30px; background: {{ $category->color }}; border-radius: 6px;"></div>
                            <span class="ms-2 fw-semibold">{{ $category->color }}</span>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Status</label>
                        <div>
                            @if($category->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Non-aktif</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Jumlah Produk</label>
                        <div class="fw-semibold">{{ $category->products->count() }} Produk</div>
                    </div>
                    <div class="col-12">
                        <label class="text-muted small">Deskripsi</label>
                        <div>{{ $category->description ?? 'Tidak ada deskripsi' }}</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-box"></i> Produk dalam Kategori</h6>
            </div>
            <div class="card-body">
                @if($category->products->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>SKU</th>
                                <th>Nama Produk</th>
                                <th>Harga Jual</th>
                                <th>Stok</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($category->products as $product)
                            <tr>
                                <td><small>{{ $product->sku }}</small></td>
                                <td>{{ $product->name }}</td>
                                <td>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                                <td>{{ $product->stock ? $product->stock->available : 0 }}</td>
                                <td>
                                    @if($product->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Non-aktif</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-muted text-center py-3">Belum ada produk dalam kategori ini</p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-cog"></i> Aksi</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Kategori
                    </a>
                    @if($category->products->count() == 0)
                    <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-trash"></i> Hapus Kategori
                        </button>
                    </form>
                    @else
                    <button class="btn btn-danger w-100" disabled title="Kategori memiliki produk">
                        <i class="fas fa-trash"></i> Hapus Kategori
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
