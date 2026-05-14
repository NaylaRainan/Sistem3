@extends('layouts.app')

@section('page-title', 'Tambah Stok')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Tambah Stok Produk</h4>
        <small class="text-muted">Masukkan stok baru untuk produk</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('stock.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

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

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('stock.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Produk <span class="text-danger">*</span></label>
                        <select class="form-select @error('product_id') is-invalid @enderror" name="product_id" required>
                            <option value="">Pilih Produk</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" data-current-stock="{{ $product->stock ? $product->stock->available : 0 }}">
                                    {{ $product->name }} (SKU: {{ $product->sku }})
                                    - Stok Saat Ini: {{ $product->stock ? $product->stock->available : 0 }} {{ $product->unit }}
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Jenis Perubahan <span class="text-danger">*</span></label>
                        <select class="form-select @error('type') is-invalid @enderror" name="type" required onchange="toggleType(this.value)">
                            <option value="in">Tambah Stok (Masuk)</option>
                            <option value="adjustment">Set Stok (Adjustment)</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                               name="quantity" value="{{ old('quantity', 1) }}" min="1" required>
                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Referensi</label>
                        <input type="text" class="form-control @error('reference') is-invalid @enderror" 
                               name="reference" value="{{ old('reference') }}"
                               placeholder="Contoh: PO-001, Restock, dll">
                        @error('reference')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  name="description" rows="3" placeholder="Keterangan tambahan">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('stock.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="fas fa-save"></i> Simpan Stok
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function toggleType(type) {
    const quantityInput = document.querySelector('input[name="quantity"]');
    const productSelect = document.querySelector('select[name="product_id"]');
    
    if (type === 'adjustment') {
        const currentStock = productSelect.options[productSelect.selectedIndex].getAttribute('data-current-stock');
        quantityInput.placeholder = 'Set stok baru ke: ' + currentStock;
    } else {
        quantityInput.placeholder = 'Tambah stok sebesar: 1';
    }
}

document.querySelector('select[name="product_id"]').addEventListener('change', function() {
    const type = document.querySelector('select[name="type"]').value;
    toggleType(type);
});
</script>
@endsection
