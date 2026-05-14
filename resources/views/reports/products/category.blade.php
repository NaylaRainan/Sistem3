@extends('layouts.app')

@section('page-title', 'Laporan Produk Per Kategori')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Laporan Produk Per Kategori</h4>
        <small class="text-muted">Statistik produk berdasarkan kategori</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Produk Per Kategori</h6>
        <div>
            <button onclick="exportPDF()" class="btn btn-outline-danger btn-sm">
                <i class="fas fa-file-pdf"></i> PDF
            </button>
            <button onclick="exportExcel()" class="btn btn-outline-success btn-sm">
                <i class="fas fa-file-excel"></i> Excel
            </button>
        </div>
    </div>
    <div class="card-body">
        @if($categories->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover" id="reportTable">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Jumlah Produk</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-2">
                                    <i class="fas fa-{{ getCategoryIcon($category->name) }} text-primary"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $category->name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="fw-bold">{{ $category->products_count }}</td>
                        <td>
                            @if($category->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Non-aktif</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-tags fa-3x text-muted mb-3"></i>
            <p class="text-muted">Tidak ada data kategori</p>
        </div>
        @endif
    </div>
</div>

<script>
function exportPDF() {
    // Create print-specific styling
    const style = document.createElement('style');
    style.textContent = `
        @media print {
            * {
                visibility: hidden;
            }
            #reportTable, #reportTable * {
                visibility: visible;
            }
            #reportTable {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                margin: 0;
                padding: 20px;
            }
            body {
                background: white !important;
                margin: 0;
            }
            @page {
                margin: 0.5cm;
            }
        }
    `;
    document.head.appendChild(style);
    window.print();
    document.head.removeChild(style);
}

function exportExcel() {
    let table = document.getElementById('reportTable');
    let rows = table.querySelectorAll('tr');
    let csv = [];
    
    for (let i = 0; i < rows.length; i++) {
        let row = [], cols = rows[i].querySelectorAll('td, th');
        for (let j = 0; j < cols.length; j++) {
            row.push(cols[j].innerText);
        }
        csv.push(row.join(','));
    }
    
    let csvFile = new Blob([csv.join('\n')], {type: 'text/csv'});
    let downloadLink = document.createElement('a');
    downloadLink.download = 'laporan-produk-per-kategori.csv';
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = 'none';
    document.body.appendChild(downloadLink);
    downloadLink.click();
}

function getCategoryIcon(name) {
    const icons = {
        'Elektronik': 'laptop',
        'Pakaian': 'tshirt',
        'Makanan': 'utensils',
        'Minuman': 'coffee',
        'Perabot': 'couch',
        'Olahraga': 'running',
        'Kesehatan': 'medkit',
        'Buku': 'book',
        'Mainan': 'gamepad',
        'Otomotif': 'car'
    };
    return icons[name] || 'box';
}
</script>
@endsection
