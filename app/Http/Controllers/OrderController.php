<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Sale::with(['customer', 'saleDetails.product'])
            ->whereNotNull('order_status')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('orders.index', compact('orders'));
    }

    public function show(Sale $order)
    {
        $order->load(['customer', 'saleDetails.product', 'user']);
        return view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Sale $order)
    {
        $request->validate([
            'order_status' => 'required|in:pending,packing,shipped,delivered,cancelled'
        ]);

        try {
            $order->order_status = $request->order_status;
            $order->order_status_updated_at = now();
            $order->save();

            return redirect()->back()
                ->with('success', 'Status pesanan berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
