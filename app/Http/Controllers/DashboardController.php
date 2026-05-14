<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\Category;
use App\Models\Customer;
use Carbon\Carbon;
use DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Use caching for better performance
        $cacheKey = 'dashboard_stats_' . auth()->id();
        
        $dashboardData = cache()->remember($cacheKey, 300, function() {
            // Get statistics with optimized queries
            $totalProducts = Product::count();
            $activeProducts = Product::where('is_active', true)->count();
            
            $totalStock = Stock::sum('quantity');
            $stockValue = Stock::with('product')
                ->get()
                ->sum(function($stock) {
                    return $stock->quantity * $stock->product->purchase_price;
                });
            
            $lowStockProducts = Product::whereHas('stock', function($query) {
                $query->where('available', '<=', DB::raw('products.min_stock'));
            })->count();
            
            $todaySales = Sale::today()->count();
            $todayRevenue = Sale::today()->paid()->sum('total');
            
            // Get low stock items with eager loading
            $lowStockItems = Product::with('stock')
                ->whereHas('stock', function($query) {
                    $query->where('available', '<=', DB::raw('products.min_stock'));
                })
                ->limit(10)
                ->get();
            
            // Get recent sales with eager loading
            $recentSales = Sale::with('customer')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
            
            // Get top products with optimized query
            $topProducts = DB::table('sale_details')
                ->select(
                    'products.name', 
                    'products.sku', 
                    DB::raw('SUM(sale_details.quantity) as total_sold'),
                    DB::raw('SUM(sale_details.quantity * sale_details.unit_price) as total_revenue')
                )
                ->join('products', 'sale_details.product_id', '=', 'products.id')
                ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
                ->where('sales.status', 'paid')
                ->whereDate('sales.created_at', '>=', now()->subDays(30))
                ->groupBy('products.id', 'products.name', 'products.sku')
                ->orderBy('total_sold', 'desc')
                ->limit(5)
                ->get();
            
            // Get stock movement data for chart (last 7 days)
            $stockMovements = collect();
            
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i)->format('Y-m-d');
                $stockMovements->push([
                    'date' => now()->subDays($i)->format('d M'),
                    'stock_in' => StockMovement::whereDate('created_at', $date)
                        ->where('type', 'in')
                        ->sum('quantity'),
                    'stock_out' => StockMovement::whereDate('created_at', $date)
                        ->where('type', 'out')
                        ->sum('quantity')
                ]);
            }
            
            return compact(
                'totalProducts',
                'activeProducts',
                'totalStock',
                'stockValue',
                'lowStockProducts',
                'todaySales',
                'todayRevenue',
                'lowStockItems',
                'recentSales',
                'topProducts',
                'stockMovements'
            );
        });
        
        return view('dashboard', $dashboardData);
    }
}
