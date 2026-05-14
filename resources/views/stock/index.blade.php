@extends('layouts.app')

@section('page-title', 'Manajemen Stok')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Daftar Stok</h4>
        <small class="text-muted">Kelola stok produk</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('stock.create') }}" class="btn btn-primary-custom">
            <i class="fas fa-plus"></i> Tambah Stok
        </a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card">
    <div class="card-body">
        @if($stocks->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Stok Tersedia</th>
                        <th>Stok Minimum</th>
                        <th>Status</th>
                        <th>Terakhir Update</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stocks as $stock)
                    <tr class="{{ $stock->available <= $stock->product->min_stock ? 'table-warning' : '' }}">
                        <td>
                            <div class="d-flex align-items-center">
                                @if($stock->product->image)
                                    <img src="/storage/products/{{ $stock->product->image }}" alt="{{ $stock->product->name }}" class="img-thumbnail me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                                        <i class="fas fa-box text-muted"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-semibold">{{ $stock->product->name }}</div>
                                    <small class="text-muted">SKU: {{ $stock->product->sku }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $stock->product->category->name ?? '-' }}</td>
                        <td class="fw-bold">{{ $stock->available }} {{ $stock->product->unit }}</td>
                        <td>{{ $stock->product->min_stock }} {{ $stock->product->unit }}</td>
                        <td>
                            @if($stock->available <= 0)
                                <span class="badge bg-danger">Habis</span>
                            @elseif($stock->available <= $stock->product->min_stock)
                                <span class="badge bg-warning">Stok Rendah</span>
                            @else
                                <span class="badge bg-success">Tersedia</span>
                            @endif
                        </td>
                        <td>{{ $stock->last_updated ? $stock->last_updated->format('d/m/Y H:i') : '-' }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('stock.show', $stock) }}" class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('stock.edit', $stock) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-boxes fa-3x text-muted mb-3"></i>
            <p class="text-muted">Belum ada data stok</p>
            <a href="{{ route('stock.create') }}" class="btn btn-primary-custom">
                <i class="fas fa-plus"></i> Tambah Stok Pertama
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
