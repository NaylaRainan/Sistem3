@extends('layouts.app')

@section('page-title', 'Detail Pesanan')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Detail Pesanan</h4>
        <small class="text-muted">Informasi lengkap pesanan</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-receipt"></i> Informasi Pesanan</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Invoice</label>
                        <div class="fw-semibold"><span class="badge bg-primary">{{ $order->invoice_number }}</span></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Tanggal</label>
                        <div class="fw-semibold">{{ $order->sale_date->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Pelanggan</label>
                        <div class="fw-semibold">{{ $order->customer ? $order->customer->name : 'Walk-in' }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Email</label>
                        <div class="fw-semibold">{{ $order->customer ? $order->customer->email : '-' }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Telepon</label>
                        <div class="fw-semibold">{{ $order->phone ?? '-' }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Status Pesanan</label>
                        <div>
                            @if($order->order_status == 'pending')
                                <span class="badge bg-secondary">Pending</span>
                            @elseif($order->order_status == 'packing')
                                <span class="badge bg-warning">Packing</span>
                            @elseif($order->order_status == 'shipped')
                                <span class="badge bg-info">Diambil Kurir</span>
                            @elseif($order->order_status == 'delivered')
                                <span class="badge bg-success">Selesai</span>
                            @elseif($order->order_status == 'cancelled')
                                <span class="badge bg-danger">Dibatalkan</span>
                            @else
                                <span class="badge bg-secondary">{{ $order->order_status }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Status Pembayaran</label>
                        <div>
                            @if($order->status == 'paid')
                                <span class="badge bg-success">Lunas</span>
                            @else
                                <span class="badge bg-warning">{{ $order->status }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="text-muted small">Alamat Pengiriman</label>
                        <div>{{ $order->shipping_address ?? '-' }}</div>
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
                            @foreach($order->saleDetails as $detail)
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
                                <td>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Pajak:</td>
                                <td>Rp {{ number_format($order->tax, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Diskon:</td>
                                <td>Rp {{ number_format($order->discount, 0, ',', '.') }}</td>
                            </tr>
                            <tr class="table-success">
                                <td colspan="3" class="text-end fw-bold">Total:</td>
                                <td class="fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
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
                <h6 class="mb-0"><i class="fas fa-edit"></i> Update Status Pesanan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('orders.updateStatus', $order) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label">Status Pesanan</label>
                        <select class="form-select" name="order_status" required>
                            <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="packing" {{ $order->order_status == 'packing' ? 'selected' : '' }}>Packing</option>
                            <option value="shipped" {{ $order->order_status == 'shipped' ? 'selected' : '' }}>Diambil Kurir</option>
                            <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>Selesai</option>
                            <option value="cancelled" {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary-custom w-100">
                        <i class="fas fa-save"></i> Update Status
                    </button>
                </form>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-clock"></i> Timeline Status</h6>
            </div>
            <div class="card-body">
                @if($order->order_status_updated_at)
                <div class="d-flex align-items-center mb-2">
                    <div class="me-2">
                        <i class="fas fa-check-circle text-success"></i>
                    </div>
                    <div>
                        <div class="fw-bold">Status Diperbarui</div>
                        <small class="text-muted">{{ $order->order_status_updated_at->format('d/m/Y H:i') }}</small>
                    </div>
                </div>
                @endif
                <div class="d-flex align-items-center">
                    <div class="me-2">
                        <i class="fas fa-calendar text-primary"></i>
                    </div>
                    <div>
                        <div class="fw-bold">Pesanan Dibuat</div>
                        <small class="text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
