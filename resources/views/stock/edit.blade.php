@extends('layouts.app')

@section('page-title', 'Edit Stok')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Edit Stok Produk</h4>
        <small class="text-muted">Perbarui stok produk</small>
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
                <form action="{{ route('stock.update', $stock) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label">Produk</label>
                        <input type="text" class="form-control" value="{{ $stock->product->name }}" readonly>
                        <input type="hidden" name="product_id" value="{{ $stock->product_id }}">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Stok Saat Ini</label>
                        <input type="text" class="form-control bg-light" value="{{ $stock->available }} {{ $stock->product->unit }}" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Jenis Perubahan <span class="text-danger">*</span></label>
                        <select class="form-select @error('type') is-invalid @enderror" name="type" required onchange="toggleType(this.value)">
                            <option value="in">Tambah Stok (Masuk)</option>
                            <option value="out">Kurangi Stok (Keluar)</option>
                            <option value="adjustment">Set Stok (Adjustment)</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                               name="quantity" value="{{ old('quantity') }}" min="0" required>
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
                            <i class="fas fa-save"></i> Simpan Perubahan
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
    const currentStock = {{ $stock->available }};
    
    if (type === 'adjustment') {
        quantityInput.placeholder = 'Set stok baru ke: ' + currentStock;
    } else if (type === 'in') {
        quantityInput.placeholder = 'Tambah stok sebesar: 1';
    } else if (type === 'out') {
        quantityInput.placeholder = 'Kurangi stok sebesar: 1';
    }
}
</script>
@endsection
