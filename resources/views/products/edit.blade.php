@extends('layouts.app')

@section('page-title', 'Edit Produk')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Edit Produk</h4>
        <small class="text-muted">Perbarui informasi produk {{ $product->name }}</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <a href="{{ route('products.show', $product) }}" class="btn btn-outline-info">
            <i class="fas fa-eye"></i> Lihat Detail
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">SKU <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                                <input type="text" class="form-control @error('sku') is-invalid @enderror" 
                                       name="sku" value="{{ old('sku', $product->sku) }}" required
                                       placeholder="Contoh: NET-001">
                                @error('sku')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-box"></i></span>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       name="name" value="{{ old('name', $product->name) }}" required
                                       placeholder="Masukkan nama produk">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      name="description" rows="3" placeholder="Deskripsi produk (opsional)">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-tags"></i></span>
                                <select class="form-select @error('category_id') is-invalid @enderror" 
                                        name="category_id" required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" 
                                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Satuan <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-weight"></i></span>
                                <input type="text" class="form-control @error('unit') is-invalid @enderror" 
                                       name="unit" value="{{ old('unit', $product->unit) }}" required
                                       placeholder="Contoh: unit, pcs, box">
                                @error('unit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Harga Beli <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control @error('purchase_price') is-invalid @enderror" 
                                       name="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}" required
                                       min="0" step="0.01" placeholder="0.00">
                                @error('purchase_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Harga Jual <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control @error('selling_price') is-invalid @enderror" 
                                       name="selling_price" value="{{ old('selling_price', $product->selling_price) }}" required
                                       min="0" step="0.01" placeholder="0.00">
                                @error('selling_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Margin</label>
                            <div class="input-group">
                                <span class="input-group-text">%</span>
                                <input type="text" class="form-control" id="margin" readonly>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Stok Minimum <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-exclamation-triangle"></i></span>
                                <input type="number" class="form-control @error('min_stock') is-invalid @enderror" 
                                       name="min_stock" value="{{ old('min_stock', $product->min_stock) }}" required
                                       min="0" placeholder="10">
                                @error('min_stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Stok Maksimum <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-arrow-up"></i></span>
                                <input type="number" class="form-control @error('max_stock') is-invalid @enderror" 
                                       name="max_stock" value="{{ old('max_stock', $product->max_stock) }}" required
                                       min="0" placeholder="100">
                                @error('max_stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Gambar Produk</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-image"></i></span>
                                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                       name="image" accept="image/*">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">Format: JPG, PNG, GIF. Maksimal: 2MB. Kosongkan untuk tidak mengubah gambar.</small>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_active" 
                                       id="is_active" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Produk Aktif
                                </label>
                            </div>
                            <small class="text-muted">Centang untuk membuat produk aktif</small>
                        </div>
                        
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-primary-custom">
                                    <i class="fas fa-save"></i> Update Produk
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Produk</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">SKU</small>
                    <div class="fw-bold">{{ $product->sku }}</div>
                </div>
                
                <div class="mb-3">
                    <small class="text-muted">Stok Saat Ini</small>
                    <div class="fw-bold {{ $product->current_stock <= $product->min_stock ? 'text-danger' : 'text-success' }}">
                        {{ $product->current_stock }} {{ $product->unit }}
                    </div>
                    @if($product->current_stock <= 0)
                        <small class="text-danger">Stok habis</small>
                    @elseif($product->current_stock <= $product->min_stock)
                        <small class="text-warning">Stok rendah</small>
                    @endif
                </div>
                
                <div class="mb-3">
                    <small class="text-muted">Total Penjualan</small>
                    <div class="fw-bold">
                        {{ $product->saleDetails()->count() }} transaksi
                    </div>
                </div>
                
                <div class="mb-3">
                    <h6>Gambar Saat Ini</h6>
                    @if($product->image)
                        <img src="{{ asset('storage/products/' . $product->image) }}" 
                             alt="{{ $product->name }}" class="img-fluid rounded" style="max-height: 200px; object-fit: contain;">
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                             style="width: 100%; height: 200px;">
                            <i class="fas fa-image fa-2x text-muted"></i>
                        </div>
                    @endif
                </div>
                
                <div class="mb-3">
                    <h6>Preview Gambar Baru</h6>
                    <div id="imagePreview" class="bg-light rounded d-flex align-items-center justify-content-center" 
                         style="width: 100%; height: 200px;">
                        <i class="fas fa-image fa-2x text-muted"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Calculate margin automatically
function calculateMargin() {
    const purchasePrice = parseFloat(document.querySelector('input[name="purchase_price"]').value) || 0;
    const sellingPrice = parseFloat(document.querySelector('input[name="selling_price"]').value) || 0;
    
    if (purchasePrice > 0) {
        const margin = ((sellingPrice - purchasePrice) / purchasePrice * 100).toFixed(2);
        document.getElementById('margin').value = margin + '%';
    } else {
        document.getElementById('margin').value = '0%';
    }
}

// Image preview
function previewImage() {
    const file = document.querySelector('input[name="image"]').files[0];
    const preview = document.getElementById('imagePreview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" class="img-fluid rounded" style="max-height: 200px; object-fit: contain;">`;
        }
        reader.readAsDataURL(file);
    } else {
        preview.innerHTML = '<i class="fas fa-image fa-2x text-muted"></i>';
    }
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    document.querySelector('input[name="purchase_price"]').addEventListener('input', calculateMargin);
    document.querySelector('input[name="selling_price"]').addEventListener('input', calculateMargin);
    document.querySelector('input[name="image"]').addEventListener('change', previewImage);
    
    // Calculate initial margin
    calculateMargin();
});
</script>
@endsection
