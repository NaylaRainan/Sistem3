<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Category;
use App\Models\Customer;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        $reportCategories = [
            [
                'name' => 'Laporan Penjualan',
                'description' => 'Analisis penjualan dan pendapatan',
                'icon' => 'fa-chart-line',
                'color' => 'success',
                'reports' => [
                    ['name' => 'Laporan Harian', 'route' => 'reports.sales.daily', 'icon' => 'fa-calendar-day'],
                    ['name' => 'Laporan Bulanan', 'route' => 'reports.sales.monthly', 'icon' => 'fa-calendar-alt'],
                    ['name' => 'Laporan Per Produk', 'route' => 'reports.sales.product', 'icon' => 'fa-box'],
                    ['name' => 'Laporan Per Pelanggan', 'route' => 'reports.sales.customer', 'icon' => 'fa-users'],
                ]
            ],
            [
                'name' => 'Laporan Stok',
                'description' => 'Monitoring dan pergerakan stok',
                'icon' => 'fa-boxes',
                'color' => 'warning',
                'reports' => [
                    ['name' => 'Stok Saat Ini', 'route' => 'reports.stock.current', 'icon' => 'fa-cubes'],
                    ['name' => 'Stok Rendah', 'route' => 'reports.stock.low', 'icon' => 'fa-exclamation-triangle'],
                    ['name' => 'Pergerakan Stok', 'route' => 'reports.stock.movement', 'icon' => 'fa-exchange-alt'],
                ]
            ],
            [
                'name' => 'Laporan Produk',
                'description' => 'Data dan performa produk',
                'icon' => 'fa-box-open',
                'color' => 'info',
                'reports' => [
                    ['name' => 'Semua Produk', 'route' => 'reports.products.all', 'icon' => 'fa-list'],
                    ['name' => 'Produk Terlaris', 'route' => 'reports.products.bestseller', 'icon' => 'fa-star'],
                    ['name' => 'Produk Per Kategori', 'route' => 'reports.products.category', 'icon' => 'fa-tags'],
                ]
            ],
            [
                'name' => 'Laporan Pelanggan',
                'description' => 'Data dan aktivitas pelanggan',
                'icon' => 'fa-user-friends',
                'color' => 'primary',
                'reports' => [
                    ['name' => 'Semua Pelanggan', 'route' => 'reports.customers.all', 'icon' => 'fa-users'],
                    ['name' => 'Pelanggan Aktif', 'route' => 'reports.customers.active', 'icon' => 'fa-user-check'],
                ]
            ],
        ];

        return view('reports.index', compact('reportCategories'));
    }

    // Sales Reports
    public function salesDaily(Request $request)
    {
        $date = $request->date ?? Carbon::today()->toDateString();
        $sales = Sale::with(['customer', 'saleDetails.product'])
            ->whereDate('sale_date', $date)
            ->orderBy('sale_date', 'desc')
            ->get();

        $total = $sales->sum('total');
        $count = $sales->count();

        return view('reports.sales.daily', compact('sales', 'date', 'total', 'count'));
    }

    public function salesMonthly(Request $request)
    {
        $month = $request->month ?? Carbon::now()->format('Y-m');
        $startDate = Carbon::parse($month . '-01')->startOfMonth();
        $endDate = Carbon::parse($month . '-01')->endOfMonth();

        $sales = Sale::with(['customer', 'saleDetails.product'])
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->orderBy('sale_date', 'desc')
            ->get();

        $total = $sales->sum('total');
        $count = $sales->count();
        $monthName = Carbon::parse($month . '-01')->format('F Y');

        return view('reports.sales.monthly', compact('sales', 'month', 'monthName', 'total', 'count'));
    }

    public function salesProduct()
    {
        $products = Product::with(['category', 'saleDetails' => function($q) {
            $q->whereHas('sale', function($sale) {
                $sale->where('status', 'paid');
            });
        }])
        ->active()
        ->get()
        ->map(function($product) {
            $totalSold = $product->saleDetails->sum('quantity');
            $totalRevenue = $product->saleDetails->sum('subtotal');
            return [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'category' => $product->category->name ?? '-',
                'total_sold' => $totalSold,
                'total_revenue' => $totalRevenue,
            ];
        })
        ->sortByDesc('total_sold')
        ->values();

        return view('reports.sales.product', compact('products'));
    }

    public function salesCustomer()
    {
        $customers = Customer::with(['sales' => function($q) {
            $q->where('status', 'paid');
        }])
        ->orderBy('name')
        ->get()
        ->map(function($customer) {
            $totalSpent = $customer->sales->sum('total');
            $totalOrders = $customer->sales->count();
            return [
                'id' => $customer->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'code' => $customer->code,
                'total_spent' => $totalSpent,
                'total_orders' => $totalOrders,
            ];
        })
        ->sortByDesc('total_spent')
        ->values();

        return view('reports.sales.customer', compact('customers'));
    }

    // Stock Reports
    public function stockCurrent()
    {
        $stocks = Stock::with('product.category')
            ->has('product')
            ->get()
            ->map(function($stock) {
                return [
                    'id' => $stock->id,
                    'product_name' => $stock->product->name,
                    'sku' => $stock->product->sku,
                    'category' => $stock->product->category->name ?? '-',
                    'available' => $stock->available,
                    'quantity' => $stock->quantity,
                    'unit' => $stock->product->unit,
                    'min_stock' => $stock->product->min_stock,
                    'status' => $stock->available <= 0 ? 'Habis' : 
                              ($stock->available <= $stock->product->min_stock ? 'Stok Rendah' : 'Tersedia'),
                ];
            })
            ->sortBy('status')
            ->values();

        return view('reports.stock.current', compact('stocks'));
    }

    public function stockLow()
    {
        $stocks = Stock::with('product.category')
            ->has('product')
            ->get()
            ->filter(function($stock) {
                return $stock->available <= $stock->product->min_stock;
            })
            ->map(function($stock) {
                return [
                    'id' => $stock->id,
                    'product_name' => $stock->product->name,
                    'sku' => $stock->product->sku,
                    'category' => $stock->product->category->name ?? '-',
                    'available' => $stock->available,
                    'min_stock' => $stock->product->min_stock,
                    'unit' => $stock->product->unit,
                    'deficit' => $stock->product->min_stock - $stock->available,
                ];
            })
            ->sortBy('available')
            ->values();

        return view('reports.stock.low', compact('stocks'));
    }

    public function stockMovement()
    {
        $movements = \App\Models\StockMovement::with(['product', 'user'])
            ->orderBy('created_at', 'desc')
            ->take(100)
            ->get();

        return view('reports.stock.movement', compact('movements'));
    }

    // Product Reports
    public function productsAll()
    {
        $products = Product::with('category')
            ->active()
            ->orderBy('name')
            ->get();

        return view('reports.products.all', compact('products'));
    }

    public function productsBestseller()
    {
        $products = Product::with(['category', 'saleDetails' => function($q) {
            $q->whereHas('sale', function($sale) {
                $sale->where('status', 'paid');
            });
        }])
        ->active()
        ->get()
        ->map(function($product) {
            $totalSold = $product->saleDetails->sum('quantity');
            return [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'category' => $product->category->name ?? '-',
                'total_sold' => $totalSold,
                'selling_price' => $product->selling_price,
            ];
        })
        ->filter(function($product) {
            return $product['total_sold'] > 0;
        })
        ->sortByDesc('total_sold')
        ->take(20)
        ->values();

        return view('reports.products.bestseller', compact('products'));
    }

    public function productsCategory()
    {
        $categories = Category::withCount(['products' => function($q) {
            $q->where('is_active', true);
        }])
        ->active()
        ->orderBy('name')
        ->get();

        return view('reports.products.category', compact('categories'));
    }

    // Customer Reports
    public function customersAll()
    {
        $customers = Customer::orderBy('name')->get();
        return view('reports.customers.all', compact('customers'));
    }

    public function customersActive()
    {
        $customers = Customer::where('is_active', true)
            ->orderBy('name')
            ->get();
        return view('reports.customers.active', compact('customers'));
    }

    // Export Functions
    public function exportPDF($reportType)
    {
        // Simple PDF export using view
        $data = $this->getReportData($reportType);
        
        $pdf = \PDF::loadView('reports.pdf.' . $reportType, $data);
        return $pdf->download('report-' . $reportType . '.pdf');
    }

    public function exportExcel($reportType)
    {
        // Simple Excel export using CSV
        $data = $this->getReportData($reportType);
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="report-' . $reportType . '.csv"',
        ];

        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            // Add headers
            if (!empty($data['headers'])) {
                fputcsv($file, $data['headers']);
            }
            // Add data
            foreach ($data['rows'] as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function getReportData($reportType)
    {
        // Implement data retrieval for different report types
        // This is a placeholder - implement based on actual needs
        return [
            'headers' => [],
            'rows' => []
        ];
    }
}
