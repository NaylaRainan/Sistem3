@extends('layouts.marketplace')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4"><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h2>
            
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            
            @if(count($cartItems) > 0)
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Jumlah</th>
                                        <th>Subtotal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cartItems as $item)
                                        <tr data-product-id="{{ $item['id'] }}">
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($item['image'])
                                                        <img src="/storage/products/{{ $item['image'] }}" alt="{{ $item['name'] }}" class="img-thumbnail me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                                    @else
                                                        <div class="bg-light d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                                                            <i class="fas fa-box text-muted"></i>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <h6 class="mb-1">{{ $item['name'] }}</h6>
                                                        <small class="text-muted">SKU: {{ $item['sku'] }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                            <td>
                                                <div class="input-group input-group-sm" style="width: 120px;">
                                                    <button class="btn btn-outline-secondary" type="button" onclick="updateQuantity({{ $item['id'] }}, -1)">-</button>
                                                    <input type="text" class="form-control text-center" value="{{ $item['quantity'] }}" readonly>
                                                    <button class="btn btn-outline-secondary" type="button" onclick="updateQuantity({{ $item['id'] }}, 1)">+</button>
                                                </div>
                                            </td>
                                            <td class="fw-bold">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                            <td>
                                                <button class="btn btn-danger btn-sm" onclick="removeFromCart({{ $item['id'] }})">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <a href="{{ route('marketplace.index') }}" class="btn btn-outline-success">
                                    <i class="fas fa-arrow-left"></i> Lanjutkan Belanja
                                </a>
                            </div>
                            <div class="col-md-6 text-end">
                                <div class="mb-3">
                                    <h5>Total: <span class="text-success fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</span></h5>
                                </div>
                                <a href="{{ route('marketplace.checkout') }}" class="btn btn-success btn-lg">
                                    <i class="fas fa-credit-card"></i> Checkout
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="card shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">Keranjang Belanja Kosong</h4>
                        <p class="text-muted">Anda belum menambahkan produk apapun ke keranjang.</p>
                        <a href="{{ route('marketplace.index') }}" class="btn btn-success">
                            <i class="fas fa-store"></i> Mulai Belanja
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function removeFromCart(productId) {
    if (!confirm('Apakah Anda yakin ingin menghapus produk ini dari keranjang?')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('product_id', productId);
    
    fetch('/cart/remove', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove row from table
            const row = document.querySelector(`tr[data-product-id="${productId}"]`);
            if (row) {
                row.remove();
            }
            
            // Update cart count in navbar
            const cartCount = document.getElementById('cartCount');
            if (cartCount && data.cart_count !== undefined) {
                cartCount.textContent = data.cart_count;
                cartCount.style.display = data.cart_count > 0 ? 'inline-block' : 'none';
            }
            
            // Show success message
            showNotification('Berhasil', 'Produk dihapus dari keranjang', 'success');
            
            // Reload page if cart is empty
            const remainingRows = document.querySelectorAll('tbody tr');
            if (remainingRows.length === 0) {
                location.reload();
            }
        } else {
            showNotification('Gagal', data.message || 'Gagal menghapus produk', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error', 'Terjadi kesalahan saat menghapus produk', 'error');
    });
}

function updateQuantity(productId, change) {
    // TODO: Implement quantity update
    showNotification('Info', 'Fitur update quantity akan segera hadir', 'info');
}

function showNotification(title, message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        <strong>${title}</strong> ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}
</script>
@endsection
