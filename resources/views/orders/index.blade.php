@extends('layouts.app')

@section('page-title', 'Manajemen Pesanan')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Daftar Pesanan</h4>
        <small class="text-muted">Kelola pesanan dari marketplace</small>
    </div>
    <div class="col-md-6 text-end">
        <div class="d-flex gap-2">
            <button class="btn btn-outline-success" onclick="filterByStatus('all')">Semua</button>
            <button class="btn btn-outline-primary" onclick="filterByStatus('pending')">Pending</button>
            <button class="btn btn-outline-warning" onclick="filterByStatus('packing')">Packing</button>
            <button class="btn btn-outline-info" onclick="filterByStatus('shipped')">Diambil Kurir</button>
            <button class="btn btn-outline-success" onclick="filterByStatus('delivered')">Selesai</button>
        </div>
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
        @if($orders->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status Pesanan</th>
                        <th>Status Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td><span class="badge bg-primary">{{ $order->invoice_number }}</span></td>
                        <td>{{ $order->sale_date->format('d/m/Y H:i') }}</td>
                        <td>{{ $order->customer ? $order->customer->name : 'Walk-in' }}</td>
                        <td class="fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td>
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
                        </td>
                        <td>
                            @if($order->status == 'paid')
                                <span class="badge bg-success">Lunas</span>
                            @else
                                <span class="badge bg-warning">{{ $order->status }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $orders->links() }}
        @else
        <div class="text-center py-5">
            <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
            <p class="text-muted">Belum ada pesanan</p>
        </div>
        @endif
    </div>
</div>

<script>
function filterByStatus(status) {
    window.location.href = '{{ route('orders.index') }}?status=' + status;
}
</script>
@endsection
