<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity',
        'reserved',
        'last_updated'
    ];

    protected $casts = [
        'quantity' => 'integer',
        'reserved' => 'integer',
        'available' => 'integer',
        'last_updated' => 'datetime'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function updateStock($quantity, $type = 'adjustment')
    {
        if ($type === 'in') {
            $this->quantity += $quantity;
        } elseif ($type === 'out') {
            $this->quantity -= $quantity;
        } else {
            $this->quantity = $quantity;
        }
        
        $this->last_updated = now();
        $this->save();
    }

    public function isLowStock()
    {
        return $this->available <= $this->product->min_stock;
    }

    public function isOutOfStock()
    {
        return $this->available <= 0;
    }
}
