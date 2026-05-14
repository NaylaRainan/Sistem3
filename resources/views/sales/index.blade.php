@extends('layouts.app')

@section('page-title', 'Manajemen Penjualan')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Daftar Penjualan</h4>
        <small class="text-muted">Kelola data penjualan</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('sales.create') }}" class="btn btn-primary-custom">
            <i class="fas fa-plus"></i> Penjualan Baru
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
        @if($sales->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sales as $sale)
                    <tr>
                        <td><span class="badge bg-primary">{{ $sale->invoice_number }}</span></td>
                        <td>{{ $sale->sale_date->format('d/m/Y H:i') }}</td>
                        <td>{{ $sale->customer ? $sale->customer->name : 'Walk-in' }}</td>
                        <td class="fw-bold">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                        <td>
                            @if($sale->status == 'paid')
                                <span class="badge bg-success">Lunas</span>
                            @elseif($sale->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @else
                                <span class="badge bg-secondary">{{ $sale->status }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($sale->status != 'paid')
                                <form action="{{ route('sales.destroy', $sale) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus penjualan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $sales->links() }}
        @else
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
            <p class="text-muted">Belum ada penjualan</p>
            <a href="{{ route('sales.create') }}" class="btn btn-primary-custom">
                <i class="fas fa-plus"></i> Buat Penjualan Pertama
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
