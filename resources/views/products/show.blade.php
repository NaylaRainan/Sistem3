@extends('layouts.app')

@section('page-title', 'Detail Produk')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Detail Produk</h4>
        <small class="text-muted">Informasi lengkap produk {{ $product->name }}</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Edit
        </a>
        @if($product->saleDetails()->count() == 0)
            <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" 
                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </form>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Product Information -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Produk</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        @if($product->image)
                            <img src="{{ asset('storage/products/' . $product->image) }}" 
                                 alt="{{ $product->name }}" class="img-fluid rounded mb-3" 
                                 style="max-height: 200px; object-fit: contain;">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" 
                                 style="width: 100%; height: 200px;">
                                <i class="fas fa-box fa-3x text-muted"></i>
                            </div>
                        @endif
                        <div>
                            <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $product->is_active ? 'Aktif' : 'Non-aktif' }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <table class="table table-borderless">
                            <tr>
                                <td width="150"><strong>SKU:</strong></td>
                                <td><span class="badge bg-secondary">{{ $product->sku }}</span></td>
                            </tr>
                            <tr>
                                <td><strong>Nama Produk:</strong></td>
                                <td>{{ $product->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Deskripsi:</strong></td>
                                <td>{{ $product->description ?: 'Tidak ada deskripsi' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Kategori:</strong></td>
                                <td>
                                    <span class="badge" style="background-color: {{ $product->category->color }};">
                                        {{ $product->category->name }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Satuan:</strong></td>
                                <td>{{ $product->unit }}</td>
                            </tr>
                            <tr>
                                <td><strong>Harga Beli:</strong></td>
                                <td class="text-danger">Rp {{ number_format($product->purchase_price, 0) }}</td>
                            </tr>
                            <tr>
                                <td><strong>Harga Jual:</strong></td>
                                <td class="text-success">Rp {{ number_format($product->selling_price, 0) }}</td>
                            </tr>
                            <tr>
                                <td><strong>Margin:</strong></td>
                                <td>
                                    @php
                                        $margin = $product->purchase_price > 0 ? 
                                            (($product->selling_price - $product->purchase_price) / $product->purchase_price * 100) : 0;
                                    @endphp
                                    <span class="badge bg-info">{{ number_format($margin, 2) }}%</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock Information -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-warehouse"></i> Informasi Stok</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="text-center">
                            <h3 class="{{ $product->current_stock <= $product->min_stock ? 'text-danger' : 'text-success' }}">
                                {{ $product->current_stock }}
                            </h3>
                            <small class="text-muted">Stok Tersedia</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <h3 class="text-warning">{{ $product->min_stock }}</h3>
                            <small class="text-muted">Stok Minimum</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <h3 class="text-info">{{ $product->max_stock }}</h3>
                            <small class="text-muted">Stok Maksimum</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <h3 class="text-secondary">{{ $product->stock?->reserved ?? 0 }}</h3>
                            <small class="text-muted">Stok Dire reservasi</small>
                        </div>
                    </div>
                </div>
                
                @if($product->current_stock <= 0)
                    <div class="alert alert-danger mt-3">
                        <i class="fas fa-exclamation-triangle"></i> <strong>Stok Habis!</strong> Produk ini tidak tersedia saat ini.
                    </div>
                @elseif($product->current_stock <= $product->min_stock)
                    <div class="alert alert-warning mt-3">
                        <i class="fas fa-exclamation-triangle"></i> <strong>Stok Rendah!</strong> Segera lakukan restock untuk produk ini.
                    </div>
                @endif
            </div>
        </div>

        <!-- Stock Movements -->
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-history"></i> Riwayat Pergerakan Stok</h5>
            </div>
            <div class="card-body">
                @if($product->stockMovements->count() > 0)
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
                                @foreach($product->stockMovements as $movement)
                                    <tr>
                                        <td>{{ $movement->created_at->format('d M Y H:i') }}</td>
                                        <td>
                                            @if($movement->type == 'in')
                                                <span class="badge bg-success">Masuk</span>
                                            @elseif($movement->type == 'out')
                                                <span class="badge bg-danger">Keluar</span>
                                            @else
                                                <span class="badge bg-warning">Penyesuaian</span>
                                            @endif
                                        </td>
                                        <td class="fw-bold">
                                            @if($movement->type == 'in')
                                                <span class="text-success">+{{ $movement->quantity }}</span>
                                            @else
                                                <span class="text-danger">-{{ $movement->quantity }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $movement->reference ?: '-' }}</td>
                                        <td>{{ $movement->description ?: '-' }}</td>
                                        <td>{{ $movement->user->name }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-history fa-2x mb-2"></i>
                        <p>Belum ada pergerakan stok untuk produk ini</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-bolt"></i> Aksi Cepat</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('stock.add') }}?product_id={{ $product->id }}" class="btn btn-success">
                        <i class="fas fa-plus"></i> Tambah Stok
                    </a>
                    <a href="{{ route('stock.adjust') }}?product_id={{ $product->id }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Sesuaikan Stok
                    </a>
                    <form action="{{ route('products.toggle-status', $product) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-{{ $product->is_active ? 'secondary' : 'success' }}">
                            <i class="fas fa-{{ $product->is_active ? 'pause' : 'play' }}"></i> 
                            {{ $product->is_active ? 'Non-aktifkan' : 'Aktifkan' }} Produk
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-chart-bar"></i> Statistik</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">Total Terjual</small>
                    <div class="fw-bold">{{ $product->saleDetails()->sum('quantity') }} {{ $product->unit }}</div>
                </div>
                <div class="mb-3">
                    <small class="text-muted">Total Transaksi</small>
                    <div class="fw-bold">{{ $product->saleDetails()->count() }} transaksi</div>
                </div>
                <div class="mb-3">
                    <small class="text-muted">Total Penjualan</small>
                    <div class="fw-bold text-success">Rp {{ number_format($product->saleDetails()->sum('subtotal'), 0) }}</div>
                </div>
                <div class="mb-3">
                    <small class="text-muted">Nilai Stok</small>
                    <div class="fw-bold text-info">Rp {{ number_format($product->current_stock * $product->purchase_price, 0) }}</div>
                </div>
            </div>
        </div>

        <!-- Recent Sales -->
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-shopping-cart"></i> Penjualan Terkini</h6>
            </div>
            <div class="card-body">
                @php
                    $recentSales = $product->saleDetails()
                        ->with('sale.customer')
                        ->orderBy('created_at', 'desc')
                        ->limit(5)
                        ->get();
                @endphp
                
                @if($recentSales->count() > 0)
                    @foreach($recentSales as $saleDetail)
                        <div class="border-bottom pb-2 mb-2">
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">{{ $saleDetail->created_at->diffForHumans() }}</small>
                                <small class="text-muted">{{ $saleDetail->quantity }} {{ $product->unit }}</small>
                            </div>
                            <div class="fw-bold">{{ $saleDetail->sale->customer->name }}</div>
                            <div class="text-success">Rp {{ number_format($saleDetail->subtotal, 0) }}</div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-muted">
                        <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                        <p>Belum ada penjualan</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Auto-refresh stock information every 30 seconds
setInterval(() => {
    fetch('/api/stock/levels')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const currentProduct = data.data.find(p => p.id == {{ $product->id }});
                if (currentProduct) {
                    const stockElements = document.querySelectorAll('.stock-level');
                    stockElements.forEach(el => {
                        if (el.textContent != currentProduct.current_stock) {
                            el.textContent = currentProduct.current_stock;
                            el.style.transition = 'all 0.5s ease';
                            el.style.transform = 'scale(1.2)';
                            el.style.color = currentProduct.status === 'out' ? '#dc3545' : 
                                         (currentProduct.status === 'low' ? '#ffc107' : '#28a745');
                            
                            setTimeout(() => {
                                el.style.transform = 'scale(1)';
                            }, 500);
                        }
                    });
                }
            }
        })
        .catch(error => console.error('Error updating stock:', error));
}, 30000);
</script>
@endsection
