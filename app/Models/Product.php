<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'name',
        'description',
        'category_id',
        'purchase_price',
        'selling_price',
        'min_stock',
        'max_stock',
        'unit',
        'image',
        'is_active',
        'slug'
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'min_stock' => 'integer',
        'max_stock' => 'integer',
        'is_active' => 'boolean'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function stock()
    {
        return $this->hasOne(Stock::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeLowStock($query)
    {
        return $query->whereHas('stock', function ($stock) {
            $stock->where('available', '<=', 'products.min_stock');
        });
    }

    public function getCurrentStockAttribute()
    {
        return $this->stock?->available ?? 0;
    }
    
    public function getSlugAttribute()
    {
        return Str::slug($this->name . '-' . $this->id);
    }
    
    public function resolveRouteBinding($value, $field = null)
    {
        if (is_numeric($value)) {
            return $this->where('id', $value)->firstOrFail();
        }
        
        // Try to find by slug-like pattern
        return $this->whereRaw("REPLACE(LOWER(name), ' ', '-') LIKE ?", ['%' . str_replace('-', ' ', strtolower($value)) . '%'])
            ->orWhere('id', $value)
            ->firstOrFail();
    }
}
