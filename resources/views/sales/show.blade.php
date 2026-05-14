@extends('layouts.app')

@section('page-title', 'Detail Penjualan')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Detail Penjualan</h4>
        <small class="text-muted">Informasi lengkap penjualan</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-receipt"></i> Informasi Penjualan</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Invoice</label>
                        <div class="fw-semibold"><span class="badge bg-primary">{{ $sale->invoice_number }}</span></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Tanggal</label>
                        <div class="fw-semibold">{{ $sale->sale_date->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Pelanggan</label>
                        <div class="fw-semibold">{{ $sale->customer ? $sale->customer->name : 'Walk-in' }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Kasir</label>
                        <div class="fw-semibold">{{ $sale->user ? $sale->user->name : 'Admin' }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Metode Pembayaran</label>
                        <div class="fw-semibold">
                            @if($sale->payment_method == 'cash')
                                <i class="fas fa-money-bill-wave text-success"></i> Tunai
                            @elseif($sale->payment_method == 'transfer')
                                <i class="fas fa-university text-primary"></i> Transfer
                            @else
                                <i class="fas fa-credit-card text-warning"></i> Kredit
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Status</label>
                        <div>
                            @if($sale->status == 'paid')
                                <span class="badge bg-success">Lunas</span>
                            @elseif($sale->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @else
                                <span class="badge bg-secondary">{{ $sale->status }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-list"></i> Detail Produk</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sale->saleDetails as $detail)
                            <tr>
                                <td>{{ $detail->product ? $detail->product->name : 'N/A' }}</td>
                                <td>Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                                <td>{{ $detail->quantity }}</td>
                                <td class="fw-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Subtotal:</td>
                                <td>Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Pajak:</td>
                                <td>Rp {{ number_format($sale->tax, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Diskon:</td>
                                <td>Rp {{ number_format($sale->discount, 0, ',', '.') }}</td>
                            </tr>
                            <tr class="table-success">
                                <td colspan="3" class="text-end fw-bold">Total:</td>
                                <td class="fw-bold">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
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
                    <button onclick="window.print()" class="btn btn-primary">
                        <i class="fas fa-print"></i> Cetak Invoice
                    </button>
                    @if($sale->status != 'paid')
                    <form action="{{ route('sales.destroy', $sale) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus penjualan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Hapus Penjualan
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
