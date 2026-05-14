@extends('layouts.app')

@section('page-title', 'Laporan Penjualan Bulanan')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Laporan Penjualan Bulanan</h4>
        <small class="text-muted">Analisis penjualan per bulan</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('reports.sales.monthly') }}" method="GET">
            <div class="row align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Bulan</label>
                    <input type="month" class="form-control" name="month" value="{{ $month }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body text-center">
                <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                <h3>{{ $count }}</h3>
                <small>Total Transaksi</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body text-center">
                <i class="fas fa-money-bill-wave fa-2x mb-2"></i>
                <h3>Rp {{ number_format($total, 0, ',', '.') }}</h3>
                <small>Total Pendapatan</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-info text-white">
            <div class="card-body text-center">
                <i class="fas fa-calendar-alt fa-2x mb-2"></i>
                <h3>{{ $monthName }}</h3>
                <small>Periode</small>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Daftar Penjualan</h6>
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
        @if($sales->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover" id="reportTable">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sales as $sale)
                    <tr>
                        <td><span class="badge bg-primary">{{ $sale->invoice_number }}</span></td>
                        <td>{{ $sale->sale_date->format('d/m/Y H:i') }}</td>
                        <td>{{ $sale->customer ? $sale->customer->name : 'Walk-in' }}</td>
                        <td class="fw-bold">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                        <td>
                            @if($sale->status == 'paid')
                                <span class="badge bg-success">Lunas</span>
                            @else
                                <span class="badge bg-warning">{{ $sale->status }}</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
            <p class="text-muted">Tidak ada penjualan pada bulan ini</p>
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
    downloadLink.download = 'laporan-penjualan-bulanan-{{ $month }}.csv';
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = 'none';
    document.body.appendChild(downloadLink);
    downloadLink.click();
}
</script>
@endsection
