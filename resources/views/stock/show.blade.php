@extends('layouts.app')

@section('page-title', 'Detail Stok')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Detail Stok</h4>
        <small class="text-muted">Informasi lengkap stok produk</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('stock.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-box"></i> Informasi Produk</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Nama Produk</label>
                        <div class="fw-semibold">{{ $stock->product->name }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">SKU</label>
                        <div class="fw-semibold">{{ $stock->product->sku }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Kategori</label>
                        <div class="fw-semibold">{{ $stock->product->category->name ?? '-' }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Satuan</label>
                        <div class="fw-semibold">{{ $stock->product->unit }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Stok Tersedia</label>
                        <div class="fw-bold {{ $stock->available <= $stock->product->min_stock ? 'text-warning' : 'text-success' }}">
                            {{ $stock->available }} {{ $stock->product->unit }}
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Stok Minimum</label>
                        <div class="fw-semibold">{{ $stock->product->min_stock }} {{ $stock->product->unit }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Total Stok</label>
                        <div class="fw-semibold">{{ $stock->quantity }} {{ $stock->product->unit }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Terakhir Update</label>
                        <div class="fw-semibold">{{ $stock->last_updated ? $stock->last_updated->format('d/m/Y H:i') : '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-history"></i> Riwayat Pergerakan Stok</h6>
            </div>
            <div class="card-body">
                @if($stock->movements->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Tipe</th>
                                <th>Jumlah</th>
                                <th>Referensi</th>
                                <th>Deskripsi</th>
                                <th>User</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stock->movements as $movement)
                            <tr>
                                <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($movement->type == 'in')
                                        <span class="badge bg-success">Masuk</span>
                                    @elseif($movement->type == 'out')
                                        <span class="badge bg-danger">Keluar</span>
                                    @else
                                        <span class="badge bg-info">Adjustment</span>
                                    @endif
                                </td>
                                <td class="fw-bold">{{ $movement->quantity }}</td>
                                <td>{{ $movement->reference }}</td>
                                <td>{{ $movement->description }}</td>
                                <td>{{ $movement->user ? $movement->user->name : 'System' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-muted text-center py-3">Belum ada riwayat pergerakan stok</p>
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
                    <a href="{{ route('stock.edit', $stock) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Stok
                    </a>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-chart-line"></i> Status Stok</h6>
            </div>
            <div class="card-body text-center">
                @if($stock->available <= 0)
                    <div class="alert alert-danger mb-0">
                        <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                        <div class="fw-bold">Stok Habis</div>
                        <small>Segera restock produk ini</small>
                    </div>
                @elseif($stock->available <= $stock->product->min_stock)
                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-exclamation fa-2x mb-2"></i>
                        <div class="fw-bold">Stok Rendah</div>
                        <small>Stok di bawah minimum</small>
                    </div>
                @else
                    <div class="alert alert-success mb-0">
                        <i class="fas fa-check-circle fa-2x mb-2"></i>
                        <div class="fw-bold">Stok Aman</div>
                        <small>Stok dalam kondisi baik</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
