@extends('layouts.app')

@section('page-title', 'Laporan')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h4 class="mb-0">Pusat Laporan</h4>
        <small class="text-muted">Akses dan download berbagai laporan sistem</small>
    </div>
</div>

<div class="row">
    @foreach($reportCategories as $category)
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-{{ $category['color'] }} text-white">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas {{ $category['icon'] }} fa-2x"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">{{ $category['name'] }}</h5>
                        <small class="opacity-75">{{ $category['description'] }}</small>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    @foreach($category['reports'] as $report)
                    <a href="{{ route($report['route']) }}" class="list-group-item list-group-item-action d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas {{ $report['icon'] }} text-{{ $category['color'] }}"></i>
                        </div>
                        <div class="flex-grow-1">
                            {{ $report['name'] }}
                        </div>
                        <i class="fas fa-chevron-right text-muted"></i>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-4">
                <i class="fas fa-chart-pie fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Pilih Kategori Laporan</h5>
                <p class="text-muted">Klik salah satu kategori di atas untuk melihat laporan yang tersedia</p>
            </div>
        </div>
    </div>
</div>
@endsection
