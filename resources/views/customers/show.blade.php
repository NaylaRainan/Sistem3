@extends('layouts.app')

@section('page-title', 'Detail Pelanggan')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Detail Pelanggan</h4>
        <small class="text-muted">Informasi lengkap pelanggan</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Pelanggan</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Kode</label>
                        <div class="fw-semibold">{{ $customer->code }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Nama</label>
                        <div class="fw-semibold">{{ $customer->name }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Email</label>
                        <div class="fw-semibold">{{ $customer->email }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Telepon</label>
                        <div class="fw-semibold">{{ $customer->phone ?? '-' }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Status</label>
                        <div>
                            @if($customer->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Non-aktif</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="text-muted small">Alamat</label>
                        <div>{{ $customer->address ?? 'Tidak ada alamat' }}</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-shopping-bag"></i> Riwayat Pembelian</h6>
            </div>
            <div class="card-body">
                @if($customer->sales->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customer->sales as $sale)
                            <tr>
                                <td><small>{{ $sale->invoice_number }}</small></td>
                                <td>{{ $sale->sale_date->format('d/m/Y') }}</td>
                                <td>Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                                <td>
                                    @if($sale->status == 'paid')
                                        <span class="badge bg-success">Lunas</span>
                                    @elseif($sale->status == 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $sale->status }}</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-muted text-center py-3">Belum ada riwayat pembelian</p>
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
                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Pelanggan
                    </a>
                    <form action="{{ route('customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100" {{ $customer->sales->count() > 0 ? 'disabled' : '' }}>
                            <i class="fas fa-trash"></i> Hapus Pelanggan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
