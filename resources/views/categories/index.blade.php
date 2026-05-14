@extends('layouts.app')

@section('page-title', 'Manajemen Kategori')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Daftar Kategori</h4>
        <small class="text-muted">Kelola kategori produk</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('categories.create') }}" class="btn btn-primary-custom">
            <i class="fas fa-plus"></i> Tambah Kategori
        </a>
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
        @if($categories->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Warna</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Produk</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $category->name }}</div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div style="width: 30px; height: 30px; background: {{ $category->color }}; border-radius: 6px;"></div>
                                <span class="ms-2 text-muted">{{ $category->color }}</span>
                            </div>
                        </td>
                        <td>
                            <small class="text-muted">{{ Str::limit($category->description, 50) }}</small>
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $category->products_count }} Produk</span>
                        </td>
                        <td>
                            @if($category->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Non-aktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('categories.show', $category) }}" class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($category->products_count == 0)
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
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
        {{ $categories->links() }}
        @else
        <div class="text-center py-5">
            <i class="fas fa-tags fa-3x text-muted mb-3"></i>
            <p class="text-muted">Belum ada kategori</p>
            <a href="{{ route('categories.create') }}" class="btn btn-primary-custom">
                <i class="fas fa-plus"></i> Tambah Kategori Pertama
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
