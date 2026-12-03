<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'umkm_id',
        'category_id',
        'name',
        'code',
        'purchase_price',
        'selling_price',
        'stock',
        'min_stock',
        'description',
        'image',
    ];

    protected $casts = [
        'purchase_price' => 'float',
        'selling_price' => 'float',
        'stock' => 'integer',
        'min_stock' => 'integer',
    ];

    public function umkm()
    {
        return $this->belongsTo(Umkm::class, 'umkm_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class, 'product_id');
    }

    public function stockHistories()
    {
        return $this->hasMany(StockHistory::class, 'product_id');
    }

    public function isLowStock(): bool
    {
        return $this->stock <= $this->min_stock && $this->stock > 0;
    }

    public function isOutOfStock(): bool
    {
        return $this->stock <= 0;
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->stock <= 0) {
            return 'Habis';
        }

        if ($this->stock <= $this->min_stock) {
            return 'Menipis';
        }

        return 'Tersedia';
    }

    public function getStockBadgeColorAttribute(): string
    {
        if ($this->stock <= 0) {
            return 'danger';
        }

        if ($this->stock <= $this->min_stock) {
            return 'warning';
        }

        return 'success';
    }

    public function getImageUrlAttribute(): string
    {
        if (
            $this->image &&
            Storage::disk('public')->exists($this->image)
        ) {
            return Storage::disk('public')->url($this->image);
        }

        return 'https://placehold.co/400x300/059669/ffffff?text='
            . urlencode($this->name);
    }

    public function getFormattedSellingPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->selling_price, 0, ',', '.');
    }

    public function getFormattedPurchasePriceAttribute(): string
    {
        return 'Rp ' . number_format($this->purchase_price, 0, ',', '.');
    }
}
