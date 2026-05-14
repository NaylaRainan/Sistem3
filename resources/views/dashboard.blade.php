@extends('layouts.app')

@section('page-title', 'Dashboard')
@section('page-subtitle', 'Sistem Monitoring Stok & Penjualan Real-Time')

@section('content')
<!-- Skeleton Loading State -->
<div id="skeletonLoader" class="skeleton-overlay" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,0.9); z-index: 9999; display: flex; align-items: center; justify-content: center;">
    <div class="text-center">
        <div class="spinner-border text-success" style="width: 3rem; height: 3rem;" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-3 fw-500 text-muted">Memuat Dashboard...</p>
    </div>
</div>

<!-- Enhanced Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-lg-6 mb-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="stat-icon" style="background: linear-gradient(135deg, #28a745, #20c997); color: white;">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stat-value">{{ $totalProducts }}</div>
                <div class="stat-label">Total Produk</div>
                <div class="mt-2">
                    <small class="text-success fw-500">
                        <i class="fas fa-arrow-up"></i> {{ $activeProducts }} Aktif
                    </small>
                </div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i> 12%
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 mb-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="stat-icon" style="background: linear-gradient(135deg, #17a2b8, #6f42c1); color: white;">
                    <i class="fas fa-warehouse"></i>
                </div>
                <div class="stat-value">{{ number_format($totalStock) }}</div>
                <div class="stat-label">Total Stok</div>
                <div class="mt-2">
                    <small class="text-info fw-500">
                        <i class="fas fa-dollar-sign"></i> Rp {{ number_format($stockValue, 0) }}
                    </small>
                </div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i> 8%
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 mb-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="stat-icon" style="background: linear-gradient(135deg, #ffc107, #fd7e14); color: white;">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-value">{{ $lowStockProducts }}</div>
                <div class="stat-label">Stok Rendah</div>
                <div class="mt-2">
                    <small class="text-warning fw-500">
                        <i class="fas fa-clock"></i> Perlu restock
                    </small>
                </div>
                <div class="stat-change negative">
                    <i class="fas fa-arrow-up"></i> 3%
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 mb-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="stat-icon" style="background: linear-gradient(135deg, #007bff, #6610f2); color: white;">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-value">{{ $todaySales }}</div>
                <div class="stat-label">Penjualan Hari Ini</div>
                <div class="mt-2">
                    <small class="text-primary fw-500">
                        <i class="fas fa-dollar-sign"></i> Rp {{ number_format($todayRevenue, 0) }}
                    </small>
                </div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i> 25%
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Tables Row -->
<div class="row">
    <!-- Low Stock Alerts -->
    <div class="col-xl-6 mb-4">
        <div class="chart-container">
            <div class="chart-header">
                <div>
                    <h5 class="chart-title mb-1">
                        <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                        Alert Stok Rendah
                    </h5>
                    <p class="text-muted mb-0">Produk yang perlu segera di-restock</p>
                </div>
                <span class="badge badge-warning-custom">{{ $lowStockProducts }} Produk</span>
            </div>
            
            @if($lowStockItems->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>SKU</th>
                                <th>Stok</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lowStockItems->take(5) as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="me-2">
                                                <i class="fas fa-box text-muted"></i>
                                            </div>
                                            <div>
                                                <div class="fw-600">{{ $item->name }}</div>
                                                <small class="text-muted">{{ Str::limit($item->description, 30) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $item->sku }}</span>
                                    </td>
                                    <td>
                                        <div class="fw-bold {{ $item->current_stock <= 0 ? 'text-danger' : 'text-warning' }}">
                                            {{ $item->current_stock }}
                                        </div>
                                        <small class="text-muted">/ {{ $item->min_stock }}</small>
                                    </td>
                                    <td>
                                        @if($item->current_stock <= 0)
                                            <span class="badge badge-danger-custom">Habis</span>
                                        @else
                                            <span class="badge badge-warning-custom">Rendah</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-primary-custom" onclick="showRestockModal({{ $item->id }})">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <p class="text-success fw-600">Semua stok aman!</p>
                    <small class="text-muted">Tidak ada produk yang memerlukan perhatian</small>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Recent Sales -->
    <div class="col-xl-6 mb-4">
        <div class="chart-container">
            <div class="chart-header">
                <div>
                    <h5 class="chart-title mb-1">
                        <i class="fas fa-shopping-cart text-primary me-2"></i>
                        Penjualan Terkini
                    </h5>
                    <p class="text-muted mb-0">Transaksi penjualan terbaru</p>
                </div>
                <span class="badge badge-success-custom">Live</span>
            </div>
            
            @if($recentSales->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Pelanggan</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentSales->take(5) as $sale)
                                <tr>
                                    <td>
                                        <div class="fw-600 text-primary">{{ $sale->invoice_number }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-500">{{ $sale->customer->name }}</div>
                                        <small class="text-muted">{{ $sale->customer->email }}</small>
                                    </td>
                                    <td>
                                        <div class="fw-500">{{ $sale->sale_date->format('d M Y') }}</div>
                                        <small class="text-muted">{{ $sale->sale_date->format('H:i') }}</small>
                                    </td>
                                    <td>
                                        <div class="fw-700 text-success">Rp {{ number_format($sale->total, 0) }}</div>
                                    </td>
                                    <td>
                                        @if($sale->status === 'paid')
                                            <span class="badge badge-success-custom">Lunas</span>
                                        @else
                                            <span class="badge badge-warning-custom">Pending</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada penjualan hari ini</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Notifications Toast Container -->
<div id="notificationsContainer" class="position-fixed top-0 end-0 p-3" style="z-index: 1050; max-width: 350px;"></div>

@endsection

@section('scripts')
<script>
// Hide skeleton loader when page is ready
window.addEventListener('load', function() {
    const skeletonLoader = document.getElementById('skeletonLoader');
    if (skeletonLoader) {
        setTimeout(() => {
            skeletonLoader.style.transition = 'opacity 0.5s ease';
            skeletonLoader.style.opacity = '0';
            setTimeout(() => {
                skeletonLoader.style.display = 'none';
            }, 500);
        }, 300);
    }
});

// Show notification toast
function showNotification(title, message, type = 'info') {
    const container = document.getElementById('notificationsContainer');
    const toastId = 'toast-' + Date.now();
    
    const toastHtml = `
        <div id="${toastId}" class="toast align-items-center text-white bg-${type === 'success' ? 'success' : type === 'warning' ? 'warning' : 'info'} border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <strong class="me-2">${title}</strong>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', toastHtml);
    
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, {
        autohide: true,
        delay: 5000
    });
    
    toast.show();
    
    toastElement.addEventListener('hidden.bs.toast', () => {
        toastElement.remove();
    });
}

// Restock modal function
function showRestockModal(productId) {
    // Implement restock modal functionality
    console.log('Show restock modal for product:', productId);
}

// Initialize tooltips
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
});
</script>
@endsection
