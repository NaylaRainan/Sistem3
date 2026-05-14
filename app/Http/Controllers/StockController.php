<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;
use App\Models\Product;
use App\Models\StockMovement;
use DB;

class StockController extends Controller
{
    public function index()
    {
        $stocks = Stock::with('product.category')
            ->has('product')
            ->get()
            ->sortBy(function($stock) {
                return $stock->available <= $stock->product->min_stock ? 0 : 1;
            });
        
        return view('stock.index', compact('stocks'));
    }

    public function create()
    {
        $products = Product::with('category')->active()->orderBy('name')->get();
        return view('stock.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'type' => 'required|in:in,adjustment',
            'reference' => 'nullable|string|max:100',
            'description' => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            $product = Product::findOrFail($request->product_id);
            $stock = Stock::firstOrCreate(
                ['product_id' => $request->product_id],
                [
                    'quantity' => 0,
                    'available' => 0,
                    'last_updated' => now()
                ]
            );

            $quantity = $request->quantity;
            if ($request->type == 'in') {
                $stock->quantity += $quantity;
                $stock->available += $quantity;
            } else {
                $stock->quantity = $quantity;
                $stock->available = $quantity;
            }

            $stock->last_updated = now();
            $stock->save();

            StockMovement::create([
                'product_id' => $request->product_id,
                'type' => $request->type,
                'quantity' => $quantity,
                'reference' => $request->reference ?? 'Manual Entry',
                'description' => $request->description ?? 'Stok manual adjustment',
                'user_id' => auth()->id() ?? 1
            ]);

            DB::commit();
            return redirect()->route('stock.index')
                ->with('success', 'Stok berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(Stock $stock)
    {
        $stock->load(['product', 'product.category', 'movements' => function($q) {
            $q->with('user')->orderBy('created_at', 'desc')->limit(20);
        }]);
        return view('stock.show', compact('stock'));
    }

    public function edit(Stock $stock)
    {
        $stock->load('product');
        return view('stock.edit', compact('stock'));
    }

    public function update(Request $request, Stock $stock)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
            'type' => 'required|in:in,out,adjustment',
            'reference' => 'nullable|string|max:100',
            'description' => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            $oldQuantity = $stock->available;
            $newQuantity = $request->quantity;
            
            if ($request->type == 'in') {
                $stock->quantity += $newQuantity;
                $stock->available += $newQuantity;
                $movementQuantity = $newQuantity;
            } elseif ($request->type == 'out') {
                if ($stock->available < $newQuantity) {
                    throw new \Exception('Stok tidak mencukupi untuk pengurangan');
                }
                $stock->quantity -= $newQuantity;
                $stock->available -= $newQuantity;
                $movementQuantity = $newQuantity;
            } else {
                $stock->quantity = $newQuantity;
                $stock->available = $newQuantity;
                $movementQuantity = $newQuantity - $oldQuantity;
            }

            $stock->last_updated = now();
            $stock->save();

            StockMovement::create([
                'product_id' => $stock->product_id,
                'type' => $request->type,
                'quantity' => $movementQuantity,
                'reference' => $request->reference ?? 'Manual Edit',
                'description' => $request->description ?? 'Stok manual edit',
                'user_id' => auth()->id() ?? 1
            ]);

            DB::commit();
            return redirect()->route('stock.index')
                ->with('success', 'Stok berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
