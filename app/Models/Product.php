<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'description',
        'category',
        'brand',
        'price',
        'quantity',
        'low_stock_threshold',
        'user_id',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'quantity' => 'integer',
        'low_stock_threshold' => 'integer',
    ];

    // ─── Relationships ───────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function stockLogs()
    {
        return $this->hasMany(StockLog::class);
    }

    // ─── Scopes ──────────────────────────────────────────────────

    public function scopeLowStock($query)
    {
        return $query->whereColumn('quantity', '<=', 'low_stock_threshold');
    }

    public function scopeInStock($query)
    {
        return $query->where('quantity', '>', 0);
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('quantity', 0);
    }

    public function scopeSearch($query, $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'LIKE', "%{$term}%")
              ->orWhere('sku', 'LIKE', "%{$term}%")
              ->orWhere('brand', 'LIKE', "%{$term}%")
              ->orWhere('category', 'LIKE', "%{$term}%");
        });
    }

    // ─── Accessors ───────────────────────────────────────────────

    public function getStatusAttribute(): string
    {
        if ($this->quantity === 0) return 'out';
        if ($this->quantity <= $this->low_stock_threshold) return 'low';
        return 'in';
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'out'  => 'Out of Stock',
            'low'  => 'Low Stock',
            default => 'In Stock',
        };
    }
}