<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\Notification;
use DB;

class ApiController extends Controller
{
    public function stockLevels()
    {
        $stockLevels = Product::with('stock')
            ->active()
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'current_stock' => $product->current_stock,
                    'min_stock' => $product->min_stock,
                    'status' => $product->current_stock <= 0 ? 'out' : 
                              ($product->current_stock <= $product->min_stock ? 'low' : 'normal')
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $stockLevels,
            'timestamp' => now()->toISOString()
        ]);
    }

    public function recentSales()
    {
        $recentSales = Sale::with('customer', 'saleDetails.product')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($sale) {
                return [
                    'id' => $sale->id,
                    'invoice_number' => $sale->invoice_number,
                    'customer' => $sale->customer->name,
                    'total' => $sale->total,
                    'status' => $sale->status,
                    'created_at' => $sale->created_at->diffForHumans(),
                    'items_count' => $sale->saleDetails->count()
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $recentSales,
            'timestamp' => now()->toISOString()
        ]);
    }

    public function dashboardStats()
    {
        $stats = [
            'total_products' => Product::active()->count(),
            'low_stock_count' => Product::whereHas('stock', function($query) {
                $query->where('available', '<=', DB::raw('products.min_stock'));
            })->count(),
            'today_sales' => Sale::today()->count(),
            'today_revenue' => Sale::today()->paid()->sum('total'),
            'total_stock_value' => Stock::with('product')
                ->get()
                ->sum(function($stock) {
                    return $stock->quantity * $stock->product->purchase_price;
                })
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
            'timestamp' => now()->toISOString()
        ]);
    }

    public function stockMovements()
    {
        $movements = StockMovement::with('product', 'user')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get()
            ->map(function ($movement) {
                return [
                    'id' => $movement->id,
                    'product' => $movement->product->name,
                    'type' => $movement->type,
                    'quantity' => $movement->quantity,
                    'reference' => $movement->reference,
                    'description' => $movement->description,
                    'user' => $movement->user->name,
                    'created_at' => $movement->created_at->diffForHumans()
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $movements,
            'timestamp' => now()->toISOString()
        ]);
    }

    public function notifications()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->unread()
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'type' => $notification->type,
                    'category' => $notification->category,
                    'url' => $notification->url,
                    'created_at' => $notification->created_at->diffForHumans()
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $notifications,
            'unread_count' => Notification::where('user_id', auth()->id())->unread()->count(),
            'timestamp' => now()->toISOString()
        ]);
    }

    public function markNotificationRead($id)
    {
        $notification = Notification::where('user_id', auth()->id())
            ->findOrFail($id);
        
        $notification->markAsRead();

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read'
        ]);
    }

    public function productsRealtime()
    {
        $products = Product::with(['category', 'stock'])
            ->select('id', 'sku', 'name', 'image', 'min_stock', 'is_active', 'category_id', 'selling_price')
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'sku' => $product->sku,
                    'name' => $product->name,
                    'image' => $product->image,
                    'current_stock' => $product->current_stock,
                    'min_stock' => $product->min_stock,
                    'is_active' => $product->is_active,
                    'category' => $product->category->name,
                    'selling_price' => $product->selling_price,
                    'updated_at' => $product->updated_at->toISOString()
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $products,
            'timestamp' => now()->toISOString()
        ]);
    }
}
