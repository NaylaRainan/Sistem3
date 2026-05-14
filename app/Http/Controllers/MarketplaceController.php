<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Stock;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\StockMovement;
use App\Models\Notification;
use DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class MarketplaceController extends Controller
{
    public function index()
    {
        // Get featured products for hero section (all active products, no stock filter)
        $featuredProducts = Product::with(['category', 'stock'])
            ->active()
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();
        
        // Get categories with product count
        $categories = Category::withCount(['products' => function($query) {
            $query->where('is_active', true);
        }])
        ->active()
        ->orderBy('name')
        ->get();
        
        return view('marketplace', compact('featuredProducts', 'categories'));
    }
    
    public function products(Request $request)
    {
        // For single product details
        if ($request->has('product_id')) {
            $product = Product::with(['category', 'stock'])
                ->active()
                ->findOrFail($request->product_id);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $product->id,
                    'sku' => $product->sku,
                    'name' => $product->name,
                    'description' => $product->description,
                    'image' => $product->image,
                    'current_stock' => $product->stock ? $product->stock->available : 0,
                    'min_stock' => $product->min_stock,
                    'selling_price' => $product->selling_price,
                    'purchase_price' => $product->purchase_price,
                    'category' => $product->category->name,
                    'unit' => $product->unit,
                    'is_active' => $product->is_active
                ]
            ]);
        }
        
        // For realtime updates, return all active products with minimal data (no stock filter)
        if ($request->has('realtime')) {
            $products = Product::with(['category', 'stock'])
                ->active()
                ->select('id', 'sku', 'name', 'image', 'min_stock', 'selling_price', 'category_id', 'updated_at')
                ->get()
                ->map(function ($product) {
                    return [
                        'id' => $product->id,
                        'sku' => $product->sku,
                        'name' => $product->name,
                        'image' => $product->image,
                        'current_stock' => $product->stock ? $product->stock->available : 0,
                        'min_stock' => $product->min_stock,
                        'selling_price' => $product->selling_price,
                        'category' => $product->category->name,
                        'updated_at' => $product->updated_at->toISOString()
                    ];
                });
            
            return response()->json([
                'success' => true,
                'data' => $products,
                'timestamp' => now()->toISOString()
            ]);
        }
        
        $query = Product::with(['category', 'stock'])
            ->active();
        
        // Filter by category
        if ($request->has('category') && $request->category != 'all') {
            $query->where('category_id', $request->category);
        }
        
        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        // Sorting
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'popular':
                $query->withCount(['saleDetails' => function($q) {
                    $q->whereHas('sale', function($sale) {
                        $sale->where('status', 'paid');
                    });
                }])->orderBy('sale_details_count', 'desc');
                break;
            case 'price-low':
                $query->orderBy('selling_price', 'asc');
                break;
            case 'price-high':
                $query->orderBy('selling_price', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }
        
        $products = $query->paginate(15);
        
        // Add current_stock to each product
        $products->getCollection()->transform(function ($product) {
            $product->current_stock = $product->stock ? $product->stock->available : 0;
            $product->min_stock = $product->min_stock;
            return $product;
        });
        
        return response()->json([
            'success' => true,
            'data' => $products->items(),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total()
            ]
        ]);
    }
    
    public function categories()
    {
        $categories = Category::withCount(['products' => function($query) {
            $query->where('is_active', true);
        }])
        ->active()
        ->orderBy('name')
        ->get();
        
        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }
    
    public function stockLevels()
    {
        $stockLevels = Product::with('stock')
            ->active()
            ->get()
            ->map(function ($product) {
                $currentStock = $product->stock ? $product->stock->available : 0;
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'current_stock' => $currentStock,
                    'min_stock' => $product->min_stock,
                    'status' => $currentStock <= 0 ? 'out' : 
                              ($currentStock <= $product->min_stock ? 'low' : 'normal')
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $stockLevels,
            'timestamp' => now()->toISOString()
        ]);
    }
    
    public function productDetail($slug)
    {
        $product = Product::with(['category', 'stock', 'stockMovements' => function($query) {
            $query->with('user')->orderBy('created_at', 'desc')->limit(10);
        }])
        ->where('slug', $slug)
        ->active()
        ->firstOrFail();
        
        // Get related products
        $relatedProducts = Product::with(['category', 'stock'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->active()
            ->limit(4)
            ->get();
        
        return view('marketplace.product-detail', compact('product', 'relatedProducts'));
    }
    
    public function category($slug)
    {
        $category = Category::where('slug', $slug)->active()->firstOrFail();
        
        $products = Product::with(['category', 'stock'])
            ->where('category_id', $category->id)
            ->active()
            ->whereHas('stock', function($query) {
                $query->where('available', '>', 0);
            })
            ->paginate(15);
        
        return view('marketplace.category', compact('category', 'products'));
    }
    
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (!$query) {
            return redirect()->route('marketplace.index');
        }
        
        $products = Product::with(['category', 'stock'])
            ->active()
            ->whereHas('stock', function($query) {
                $query->where('available', '>', 0);
            })
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('sku', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->paginate(15);
        
        return view('marketplace.search', compact('products', 'query'));
    }
    
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:10'
        ]);
        
        $product = Product::with('stock')->findOrFail($request->product_id);
        
        // Check stock availability
        if (!$product->stock || $product->stock->available < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Stok tidak mencukupi'
            ], 400);
        }
        
        // Get user ID or session ID
        $userId = auth()->id();
        $sessionId = $userId ? null : session()->getId();
        
        // Check if item already in cart
        $cartQuery = \App\Models\Cart::where('product_id', $product->id);
        if ($userId) {
            $cartQuery->where('user_id', $userId);
        } else {
            $cartQuery->where('session_id', $sessionId);
        }
        
        $cartItem = $cartQuery->first();
        
        if ($cartItem) {
            // Update quantity
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            // Create new cart item
            \App\Models\Cart::create([
                'user_id' => $userId,
                'session_id' => $sessionId,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->selling_price
            ]);
        }
        
        // Create notification for low stock alert
        if ($product->stock->available <= $product->min_stock) {
            Notification::createNotification(
                1, // Admin user ID
                'Stok Menipis',
                "Produk {$product->name} ditambahkan ke keranjang. Stok tersisa: {$product->stock->available}",
                'warning',
                'stock'
            );
        }
        
        // Get updated cart count
        $cartCount = $this->getCartCount();
        
        return response()->json([
            'success' => true,
            'message' => 'Produk ditambahkan ke keranjang',
            'cart_count' => $cartCount
        ]);
    }
    
    // Get cart count
    private function getCartCount()
    {
        $userId = auth()->id();
        $sessionId = $userId ? null : session()->getId();
        
        $query = \App\Models\Cart::query();
        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            $query->where('session_id', $sessionId);
        }
        
        return $query->sum('quantity');
    }
    
    public function cart()
    {
        $userId = auth()->id();
        $sessionId = $userId ? null : session()->getId();
        
        $query = \App\Models\Cart::with('product')->whereHas('product', function($q) {
            $q->where('is_active', true);
        });
        
        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            $query->where('session_id', $sessionId);
        }
        
        $cartItems = $query->get()->map(function($cart) {
            return [
                'id' => $cart->product_id,
                'name' => $cart->product->name,
                'price' => $cart->price,
                'image' => $cart->product->image,
                'sku' => $cart->product->sku,
                'quantity' => $cart->quantity,
                'subtotal' => $cart->total,
                'current_stock' => $cart->product->stock ? $cart->product->stock->available : 0
            ];
        });
        
        $total = $cartItems->sum('subtotal');
        $cartCount = $cartItems->sum('quantity');
        
        // Return JSON if AJAX request
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $cartItems,
                'total' => $total,
                'cart_count' => $cartCount
            ]);
        }
        
        return view('marketplace.cart', compact('cartItems', 'total'));
    }
    
    public function removeFromCart(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);
        
        $userId = auth()->id();
        $sessionId = $userId ? null : session()->getId();
        
        $query = \App\Models\Cart::where('product_id', $request->product_id);
        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            $query->where('session_id', $sessionId);
        }
        
        $cartItem = $query->first();
        
        if ($cartItem) {
            $cartItem->delete();
        }
        
        // Get updated cart count
        $cartCount = $this->getCartCount();
        
        return response()->json([
            'success' => true,
            'message' => 'Produk dihapus dari keranjang',
            'cart_count' => $cartCount
        ]);
    }
    
    public function checkout()
    {
        $userId = auth()->id();
        $sessionId = $userId ? null : session()->getId();
        
        $query = \App\Models\Cart::with('product')->whereHas('product', function($q) {
            $q->where('is_active', true);
        });
        
        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            $query->where('session_id', $sessionId);
        }
        
        $cartItems = $query->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('marketplace.index')
                ->with('error', 'Keranjang belanja kosong');
        }
        
        // Check stock availability for all items
        $outOfStockItems = [];
        foreach ($cartItems as $cartItem) {
            if (!$cartItem->product->stock || $cartItem->product->stock->available < $cartItem->quantity) {
                $outOfStockItems[] = $cartItem->product->name;
            }
        }
        
        if (!empty($outOfStockItems)) {
            return back()->with('error', 'Produk berikut stoknya tidak mencukupi: ' . implode(', ', $outOfStockItems));
        }
        
        // Convert to array format for view
        $cart = $cartItems->mapWithKeys(function($cartItem) {
            return [$cartItem->product_id => [
                'id' => $cartItem->product_id,
                'name' => $cartItem->product->name,
                'price' => $cartItem->price,
                'image' => $cartItem->product->image,
                'sku' => $cartItem->product->sku,
                'quantity' => $cartItem->quantity,
                'subtotal' => $cartItem->total
            ]];
        })->toArray();
        
        return view('marketplace.checkout', compact('cart'));
    }
    
    public function processCheckout(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_email' => 'required|email|max:100',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
            'payment_method' => 'required|in:cash,transfer'
        ]);
        
        $userId = auth()->id();
        $sessionId = $userId ? null : session()->getId();
        
        $query = \App\Models\Cart::with('product')->whereHas('product', function($q) {
            $q->where('is_active', true);
        });
        
        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            $query->where('session_id', $sessionId);
        }
        
        $cartItems = $query->get();
        
        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Keranjang belanja kosong');
        }
        
        DB::beginTransaction();
        try {
            // Create or get customer
            $customer = Customer::firstOrCreate(
                ['email' => $request->customer_email],
                [
                    'code' => 'CUST-' . date('Y') . sprintf('%04d', Customer::count() + 1),
                    'name' => $request->customer_name,
                    'phone' => $request->customer_phone,
                    'address' => $request->customer_address,
                    'is_active' => true
                ]
            );
            
            // Create sale
            $sale = Sale::create([
                'invoice_number' => 'INV-' . date('Ym') . sprintf('%04d', Sale::count() + 1),
                'customer_id' => $customer->id,
                'sale_date' => now(),
                'subtotal' => 0,
                'tax' => 0,
                'discount' => 0,
                'total' => 0,
                'paid_amount' => 0,
                'change' => 0,
                'payment_method' => $request->payment_method,
                'status' => 'pending',
                'order_status' => 'pending',
                'order_status_updated_at' => now(),
                'shipping_address' => $request->customer_address,
                'phone' => $request->customer_phone,
                'user_id' => 1 // Default to admin
            ]);
            
            $subtotal = 0;
            
            // Create sale details and update stock
            foreach ($cartItems as $cartItem) {
                $product = $cartItem->product;
                $unitPrice = $cartItem->price;
                $quantity = $cartItem->quantity;
                $itemSubtotal = $unitPrice * $quantity;
                
                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $itemSubtotal,
                    'discount' => 0
                ]);
                
                $subtotal += $itemSubtotal;
                
                // Update stock
                $stock = $product->stock;
                $stock->quantity -= $quantity;
                $stock->last_updated = now();
                $stock->save();
                
                // Create stock movement
                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'out',
                    'quantity' => $quantity,
                    'reference' => $sale->invoice_number,
                    'description' => 'Penjualan marketplace ' . $sale->invoice_number,
                    'user_id' => 1
                ]);
                
                // Create notification for low stock
                if ($stock->available <= $product->min_stock) {
                    Notification::createNotification(
                        1,
                        'Stok Rendah Setelah Penjualan',
                        "Produk {$product->name} stok tersisa: {$stock->available}",
                        'warning',
                        'stock'
                    );
                }
            }
            
            // Update sale totals
            $total = $subtotal;
            $sale->update([
                'subtotal' => $subtotal,
                'total' => $total,
                'paid_amount' => $total,
                'status' => 'paid'
            ]);
            
            // Clear cart from database
            \App\Models\Cart::where(function($q) use ($userId, $sessionId) {
                if ($userId) {
                    $q->where('user_id', $userId);
                } else {
                    $q->where('session_id', $sessionId);
                }
            })->delete();
            
            // Create notification
            Notification::createNotification(
                1,
                'Penjualan Baru dari Marketplace',
                "Invoice {$sale->invoice_number} - Total: Rp " . number_format($total, 0),
                'success',
                'sales'
            );
            
            DB::commit();
            
            return redirect()->route('marketplace.index')
                ->with('success', "Pesanan berhasil! Invoice: {$sale->invoice_number}");
                
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
