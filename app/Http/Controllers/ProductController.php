<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\Notification;
use DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'stock'])
            ->orderBy('name');
        
        // Filter by search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        // Filter by category
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }
        
        // Filter by stock status
        if ($request->has('stock_status')) {
            switch ($request->stock_status) {
                case 'low':
                    $query->whereHas('stock', function($q) {
                        $q->where('available', '<=', DB::raw('products.min_stock'))
                          ->where('available', '>', 0);
                    });
                    break;
                case 'out':
                    $query->whereHas('stock', function($q) {
                        $q->where('available', '<=', 0);
                    });
                    break;
                case 'normal':
                    $query->whereHas('stock', function($q) {
                        $q->where('available', '>', DB::raw('products.min_stock'));
                    });
                    break;
            }
        }
        
        // Filter by active status
        if ($request->has('status') && $request->status != '') {
            $query->where('is_active', $request->status === 'active');
        }
        
        $products = $query->paginate(15);
        $categories = Category::active()->orderBy('name')->get();
        
        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::active()->orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // Debug: Log all request data
        \Log::info('Product Store Request:', $request->all());
        
        try {
            $validated = $request->validate([
                'sku' => 'required|string|max:50|unique:products',
                'name' => 'required|string|max:200',
                'description' => 'nullable|string',
                'category_id' => 'required|exists:categories,id',
                'purchase_price' => 'required|numeric|min:0',
                'selling_price' => 'required|numeric|min:0',
                'min_stock' => 'required|integer|min:0',
                'max_stock' => 'required|integer|min:0',
                'unit' => 'required|string|max:20',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);
            
            \Log::info('Validation passed', $validated);

            DB::beginTransaction();
            
            $productData = $request->except(['image', 'is_active']);
            $productData['is_active'] = $request->has('is_active') ? 1 : 0;
            $productData['slug'] = Str::slug($request->name . '-' . time());
            
            \Log::info('Creating product with data:', $productData);
            
            $product = Product::create($productData);
            
            \Log::info('Product created with ID: ' . $product->id);
            
            // Handle image upload
            if ($request->hasFile('image')) {
                try {
                    $image = $request->file('image');
                    $imageName = time() . '_' . Str::slug($product->name) . '.' . $image->getClientOriginalExtension();
                    
                    \Log::info('Uploading image: ' . $imageName);
                    
                    $path = $image->storeAs('products', $imageName, 'public');
                    
                    \Log::info('Image stored at: ' . $path);
                    
                    $product->update(['image' => $imageName]);
                } catch (\Exception $imgEx) {
                    \Log::error('Image upload failed: ' . $imgEx->getMessage());
                    // Continue without image - don't fail the whole operation
                }
            }
            
            // Create stock entry
            Stock::create([
                'product_id' => $product->id,
                'quantity' => 0,
                'reserved' => 0,
                'last_updated' => now()
            ]);
            
            \Log::info('Stock entry created for product: ' . $product->id);
            
            // Create notification
            try {
                Notification::createNotification(
                    auth()->id(),
                    'Produk Baru Ditambahkan',
                    "Produk {$product->name} ({$product->sku}) telah ditambahkan ke sistem.",
                    'success',
                    'stock'
                );
            } catch (\Exception $notifEx) {
                \Log::error('Notification creation failed: ' . $notifEx->getMessage());
                // Continue without notification
            }
            
            DB::commit();
            
            \Log::info('Product saved successfully: ' . $product->id);
            
            return redirect()->route('products.index')
                ->with('success', 'Produk berhasil ditambahkan. ID: ' . $product->id);
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed: ', $e->errors());
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('error', 'Validasi gagal: ' . implode(', ', Arr::flatten($e->errors())));
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Product store failed: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage() . ' (File: ' . $e->getFile() . ':' . $e->getLine() . ')');
        }
    }

    public function show(Product $product)
    {
        $product->load(['category', 'stock', 'stockMovements' => function($query) {
            $query->with('user')->orderBy('created_at', 'desc')->limit(20);
        }]);
        
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::active()->orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'sku' => 'required|string|max:50|unique:products,sku,' . $product->id,
            'name' => 'required|string|max:200',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'min_stock' => 'required|integer|min:0',
            'max_stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        DB::beginTransaction();
        try {
            $productData = $request->except(['image', 'is_active']);
            $productData['is_active'] = $request->has('is_active') ? 1 : 0;
            
            // Update slug if name changed
            if ($request->name !== $product->name) {
                $productData['slug'] = Str::slug($request->name . '-' . $product->id);
            }
            
            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image
                if ($product->image) {
                    Storage::disk('public')->delete('products/' . $product->image);
                }
                
                $image = $request->file('image');
                $imageName = time() . '_' . Str::slug($product->name) . '.' . $image->getClientOriginalExtension();
                $image->storeAs('products', $imageName, 'public');
                $productData['image'] = $imageName;
            }
            
            $product->update($productData);
            
            // Create notification for important changes
            if ($request->has('is_active') != $product->wasChanged('is_active')) {
                $status = $product->is_active ? 'diaktifkan' : 'dinonaktifkan';
                Notification::createNotification(
                    auth()->id(),
                    'Status Produk Diubah',
                    "Produk {$product->name} ({$product->sku}) telah {$status}.",
                    'warning',
                    'stock'
                );
            }
            
            DB::commit();
            
            return redirect()->route('products.index')
                ->with('success', 'Produk berhasil diperbarui.');
                
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy(Product $product)
    {
        // Check if product has sales
        if ($product->saleDetails()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Produk tidak dapat dihapus karena sudah ada transaksi penjualan.');
        }
        
        DB::beginTransaction();
        try {
            // Delete image
            if ($product->image) {
                Storage::disk('public')->delete('products/' . $product->image);
            }
            
            // Delete stock and stock movements
            $product->stockMovements()->delete();
            $product->stock()->delete();
            
            // Delete product
            $productName = $product->name;
            $productSku = $product->sku;
            $product->delete();
            
            // Create notification
            Notification::createNotification(
                auth()->id(),
                'Produk Dihapus',
                "Produk {$productName} ({$productSku}) telah dihapus dari sistem.",
                'error',
                'stock'
            );
            
            DB::commit();
            
            return redirect()->route('products.index')
                ->with('success', 'Produk berhasil dihapus.');
                
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    public function toggleStatus(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);
        
        $status = $product->is_active ? 'diaktifkan' : 'dinonaktifkan';
        
        Notification::createNotification(
            auth()->id(),
            'Status Produk Diubah',
            "Produk {$product->name} ({$product->sku}) telah {$status}.",
            'warning',
            'stock'
        );
        
        return redirect()->back()
            ->with('success', "Produk berhasil {$status}.");
    }
}
