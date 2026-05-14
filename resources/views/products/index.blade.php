@extends('layouts.app')

@section('page-title', 'Manajemen Produk')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Daftar Produk</h4>
        <small class="text-muted">Kelola produk dan monitoring stok</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('products.create') }}" class="btn btn-primary-custom">
            <i class="fas fa-plus"></i> Tambah Produk
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('products.index') }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Pencarian</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" name="search" 
                               value="{{ request('search') }}" placeholder="Cari nama, SKU, atau deskripsi...">
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Kategori</label>
                    <select class="form-select" name="category">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" 
                                    {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status Stok</label>
                    <select class="form-select" name="stock_status">
                        <option value="">Semua Status</option>
                        <option value="normal" {{ request('stock_status') == 'normal' ? 'selected' : '' }}>Normal</option>
                        <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Rendah</option>
                        <option value="out" {{ request('stock_status') == 'out' ? 'selected' : '' }}>Habis</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status Produk</label>
                    <select class="form-select" name="status">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Non-aktif</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-outline-secondary flex-fill">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Products Table -->
<div class="card">
    <div class="card-body">
        @if($products->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-custom">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>SKU</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>
                                    @if($product->image)
                                        <img src="{{ asset('storage/products/' . $product->image) }}" 
                                             alt="{{ $product->name }}" class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px;">
                                            <i class="fas fa-box text-muted"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $product->sku }}</span>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $product->name }}</div>
                                    <small class="text-muted">{{ Str::limit($product->description, 50) }}</small>
                                </td>
                                <td>
                                    <span class="badge" style="background-color: {{ $product->category->color }};">
                                        {{ $product->category->name }}
                                    </span>
                                </td>
                                <td>Rp {{ number_format($product->purchase_price, 0) }}</td>
                                <td>Rp {{ number_format($product->selling_price, 0) }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="fw-bold {{ $product->current_stock <= $product->min_stock ? 'text-danger' : 'text-success' }}"
                                              data-stock-level="{{ $product->current_stock }}">
                                            {{ $product->current_stock }}
                                        </span>
                                        <small class="text-muted ms-1">/ {{ $product->min_stock }}</small>
                                    </div>
                                    @if($product->current_stock <= 0)
                                        <small class="text-danger">Habis</small>
                                    @elseif($product->current_stock <= $product->min_stock)
                                        <small class="text-warning">Rendah</small>
                                    @endif
                                </td>
                                <td>
                                    @if($product->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Non-aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('products.show', $product) }}" 
                                           class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('products.edit', $product) }}" 
                                           class="btn btn-sm btn-outline-warning" data-bs-toggle="tooltip" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('products.toggle-status', $product) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="btn btn-sm btn-outline-{{ $product->is_active ? 'secondary' : 'success' }}"
                                                    data-bs-toggle="tooltip" 
                                                    title="{{ $product->is_active ? 'Non-aktifkan' : 'Aktifkan' }}">
                                                <i class="fas fa-{{ $product->is_active ? 'pause' : 'play' }}"></i>
                                            </button>
                                        </form>
                                        @if($product->saleDetails()->count() == 0)
                                            <form action="{{ route('products.destroy', $product) }}" method="POST" 
                                                  class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                        data-bs-toggle="tooltip" title="Hapus">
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
            
            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Menampilkan {{ $products->firstItem() }} - {{ $products->lastItem() }} 
                    dari {{ $products->total() }} produk
                </div>
                {{ $products->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-box fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Belum ada produk</h5>
                <p class="text-muted">Mulai dengan menambahkan produk pertama Anda</p>
                <a href="{{ route('products.create') }}" class="btn btn-primary-custom">
                    <i class="fas fa-plus"></i> Tambah Produk
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
// Auto-refresh stock levels every 30 seconds
setInterval(() => {
    fetch('/api/stock/levels')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                data.data.forEach(product => {
                    const stockElement = document.querySelector(`[data-stock-level="${product.id}"]`);
                    if (stockElement) {
                        const oldValue = parseInt(stockElement.textContent);
                        if (oldValue !== product.current_stock) {
                            stockElement.textContent = product.current_stock;
                            stockElement.style.transition = 'all 0.5s ease';
                            stockElement.style.transform = 'scale(1.2)';
                            stockElement.style.color = product.status === 'out' ? '#dc3545' : 
                                                 (product.status === 'low' ? '#ffc107' : '#28a745');
                            
                            setTimeout(() => {
                                stockElement.style.transform = 'scale(1)';
                            }, 500);
                        }
                    }
                });
            }
        })
        .catch(error => console.error('Error updating stock levels:', error));
}, 30000);

// Real-time product updates (images and stock)
let previousProducts = [];

function updateProductData() {
    fetch('/api/products/realtime')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const currentProducts = data.data;
                
                // Check for new or updated products
                currentProducts.forEach(product => {
                    const prevProduct = previousProducts.find(p => p.id === product.id);
                    
                    // Find product row in table
                    const rows = document.querySelectorAll('table tbody tr');
                    rows.forEach(row => {
                        const skuCell = row.querySelector('td:nth-child(2)');
                        if (skuCell && skuCell.textContent.trim() === product.sku) {
                            // Update image if changed
                            const imgCell = row.querySelector('td:first-child');
                            if (imgCell) {
                                const currentImg = imgCell.querySelector('img');
                                const newImageUrl = product.image ? `/storage/products/${product.image}` : null;
                                
                                if (product.image && (!currentImg || !currentImg.src.includes(product.image))) {
                                    // Image changed or added
                                    imgCell.innerHTML = `<img src="${newImageUrl}?t=${Date.now()}" 
                                         alt="${product.name}" class="rounded product-image-transition" 
                                         style="width: 40px; height: 40px; object-fit: cover;">`;
                                } else if (!product.image && currentImg) {
                                    // Image removed
                                    imgCell.innerHTML = `<div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                         style="width: 40px; height: 40px;">
                                        <i class="fas fa-box text-muted"></i>
                                    </div>`;
                                }
                            }
                            
                            // Update stock with animation
                            const stockEl = row.querySelector('[data-stock-level]');
                            if (stockEl) {
                                const oldValue = parseInt(stockEl.textContent);
                                const newValue = product.current_stock;
                                
                                if (oldValue !== newValue) {
                                    stockEl.textContent = newValue;
                                    stockEl.style.color = newValue <= product.min_stock ? '#dc3545' : '#28a745';
                                    stockEl.style.transition = 'all 0.5s ease';
                                    stockEl.style.transform = 'scale(1.3)';
                                    
                                    setTimeout(() => {
                                        stockEl.style.transform = 'scale(1)';
                                    }, 500);
                                    
                                    // Update stock status label
                                    const stockStatusCell = stockEl.closest('td');
                                    const statusLabel = stockStatusCell.querySelector('small');
                                    if (statusLabel) {
                                        if (newValue <= 0) {
                                            statusLabel.textContent = 'Habis';
                                            statusLabel.className = 'text-danger';
                                        } else if (newValue <= product.min_stock) {
                                            statusLabel.textContent = 'Rendah';
                                            statusLabel.className = 'text-warning';
                                        } else {
                                            statusLabel.textContent = '';
                                        }
                                    }
                                }
                            }
                            
                            // Update status badge
                            const statusCell = row.querySelector('td:nth-child(8)');
                            if (statusCell) {
                                const isActive = product.is_active;
                                statusCell.innerHTML = isActive ? 
                                    '<span class="badge bg-success">Aktif</span>' : 
                                    '<span class="badge bg-secondary">Non-aktif</span>';
                            }
                        }
                    });
                });
                
                previousProducts = currentProducts;
            }
        })
        .catch(error => console.error('Error updating products:', error));
}

// Initial load
fetch('/api/products/realtime')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            previousProducts = data.data;
        }
    });

// Update every 5 seconds for real-time feel
setInterval(updateProductData, 5000);

// Add CSS for image transition
const style = document.createElement('style');
style.textContent = `
    .product-image-transition {
        transition: all 0.5s ease;
        animation: fadeInScale 0.5s ease;
    }
    
    @keyframes fadeInScale {
        0% { opacity: 0; transform: scale(0.8); }
        100% { opacity: 1; transform: scale(1); }
    }
`;
document.head.appendChild(style);

// Initialize tooltips
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
});
</script>
@endsection
