@extends('layouts.app')

@section('page-title', 'Tambah Produk')

@section('content')

<!-- Error Alert -->
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Error!</strong> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- Validation Errors -->
@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Terjadi Kesalahan:</strong>
    <ul class="mb-0">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Tambah Produk Baru</h4>
        <small class="text-muted">Masukkan informasi produk yang akan ditambahkan</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">SKU <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                                <input type="text" class="form-control @error('sku') is-invalid @enderror" 
                                       name="sku" value="{{ old('sku') }}" required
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
                                       name="name" value="{{ old('name') }}" required
                                       placeholder="Masukkan nama produk">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      name="description" rows="3" placeholder="Deskripsi produk (opsional)">{{ old('description') }}</textarea>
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
                                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                                       name="unit" value="{{ old('unit', 'unit') }}" required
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
                                       name="purchase_price" value="{{ old('purchase_price') }}" required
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
                                       name="selling_price" value="{{ old('selling_price') }}" required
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
                                       name="min_stock" value="{{ old('min_stock', 10) }}" required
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
                                       name="max_stock" value="{{ old('max_stock', 100) }}" required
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
                            <small class="text-muted">Format: JPG, PNG, GIF. Maksimal: 2MB</small>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_active" 
                                       id="is_active" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Produk Aktif
                                </label>
                            </div>
                            <small class="text-muted">Centang untuk membuat produk aktif segera setelah ditambahkan</small>
                        </div>
                        
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-primary-custom">
                                    <i class="fas fa-save"></i> Simpan Produk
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
                <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informasi</h6>
            </div>
            <div class="card-body">
                <!-- Storage Link Check -->
                @php
                    $storageLinkExists = file_exists(public_path('storage'));
                @endphp
                @if(!$storageLinkExists)
                <div class="alert alert-warning">
                    <h6 class="alert-heading"><i class="fas fa-exclamation-triangle"></i> Perhatian!</h6>
                    <p class="mb-0">Storage link belum dibuat. Jalankan: <code>php artisan storage:link</code></p>
                </div>
                @endif
                
                <div class="alert alert-info">
                    <h6 class="alert-heading"><i class="fas fa-lightbulb"></i> Tips</h6>
                    <ul class="mb-0">
                        <li>SKU harus unik untuk setiap produk</li>
                        <li>Stok minimum akan memicu notifikasi peringatan</li>
                        <li>Harga beli digunakan untuk perhitungan nilai stok</li>
                        <li>Gambar produk opsional tapi direkomendasikan</li>
                    </ul>
                </div>
                
                <div class="mb-3">
                    <h6>Preview Gambar</h6>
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
