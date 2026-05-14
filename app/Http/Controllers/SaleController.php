<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Stock;
use App\Models\StockMovement;
use DB;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with(['customer', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::with(['stock', 'category'])
            ->active()
            ->whereHas('stock', function($q) {
                $q->where('available', '>', 0);
            })
            ->get();
        $customers = Customer::where('is_active', true)->orderBy('name')->get();
        return view('sales.create', compact('products', 'customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:cash,transfer,credit'
        ]);

        DB::beginTransaction();
        try {
            $subtotal = 0;
            $saleItems = [];

            foreach ($request->items as $item) {
                $product = Product::with('stock')->findOrFail($item['product_id']);
                
                if (!$product->stock || $product->stock->available < $item['quantity']) {
                    throw new \Exception("Stok {$product->name} tidak mencukupi");
                }

                $unitPrice = $product->selling_price;
                $quantity = $item['quantity'];
                $itemSubtotal = $unitPrice * $quantity;
                $subtotal += $itemSubtotal;

                $saleItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $itemSubtotal,
                    'discount' => 0
                ];
            }

            $sale = Sale::create([
                'invoice_number' => 'INV-' . date('Ym') . sprintf('%04d', Sale::count() + 1),
                'customer_id' => $request->customer_id,
                'sale_date' => now(),
                'subtotal' => $subtotal,
                'tax' => 0,
                'discount' => 0,
                'total' => $subtotal,
                'paid_amount' => $subtotal,
                'change' => 0,
                'payment_method' => $request->payment_method,
                'status' => 'paid',
                'user_id' => auth()->id() ?? 1
            ]);

            foreach ($saleItems as $item) {
                SaleDetail::create(array_merge($item, ['sale_id' => $sale->id]));
                
                $product = Product::with('stock')->find($item['product_id']);
                $stock = $product->stock;
                $stock->quantity -= $item['quantity'];
                $stock->last_updated = now();
                $stock->save();

                StockMovement::create([
                    'product_id' => $item['product_id'],
                    'type' => 'out',
                    'quantity' => $item['quantity'],
                    'reference' => $sale->invoice_number,
                    'description' => 'Penjualan ' . $sale->invoice_number,
                    'user_id' => auth()->id() ?? 1
                ]);
            }

            DB::commit();
            return redirect()->route('sales.index')
                ->with('success', 'Penjualan berhasil dicatat. Invoice: ' . $sale->invoice_number);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'saleDetails.product', 'user']);
        return view('sales.show', compact('sale'));
    }

    public function destroy(Sale $sale)
    {
        if ($sale->status === 'paid') {
            return redirect()->back()
                ->with('error', 'Penjualan yang sudah dibayar tidak dapat dihapus.');
        }

        DB::beginTransaction();
        try {
            foreach ($sale->saleDetails as $detail) {
                $stock = Stock::where('product_id', $detail->product_id)->first();
                if ($stock) {
                    $stock->quantity += $detail->quantity;
                    $stock->last_updated = now();
                    $stock->save();
                }
            }

            $sale->saleDetails()->delete();
            $sale->delete();

            DB::commit();
            return redirect()->route('sales.index')
                ->with('success', 'Penjualan berhasil dihapus dan stok dikembalikan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
