@extends('layouts.app')

@section('page-title', 'Laporan Produk Terlaris')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Laporan Produk Terlaris</h4>
        <small class="text-muted">20 produk dengan penjualan tertinggi</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Produk Terlaris</h6>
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
        @if($products->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover" id="reportTable">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Nama Produk</th>
                        <th>SKU</th>
                        <th>Kategori</th>
                        <th>Total Terjual</th>
                        <th>Harga Jual</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $index => $product)
                    <tr>
                        <td><span class="badge bg-primary">{{ $index + 1 }}</span></td>
                        <td>{{ $product['name'] }}</td>
                        <td>{{ $product['sku'] }}</td>
                        <td>{{ $product['category'] }}</td>
                        <td class="fw-bold">{{ $product['total_sold'] }}</td>
                        <td>Rp {{ number_format($product['selling_price'], 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-star fa-3x text-muted mb-3"></i>
            <p class="text-muted">Tidak ada data penjualan produk</p>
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
    downloadLink.download = 'laporan-produk-terlaris.csv';
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = 'none';
    document.body.appendChild(downloadLink);
    downloadLink.click();
}
</script>
@endsection
