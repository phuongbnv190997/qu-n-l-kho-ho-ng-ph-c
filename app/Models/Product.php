<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'sku',
        'name',
        'unit',
        'cost_price',
        'sale_price',
        'stock_quantity',
        'min_stock',
        'expired_at',
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'expired_at' => 'date',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(StockTransaction::class);
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity <= $this->min_stock;
    }

    public function isExpired(): bool
    {
        if (! $this->expired_at) {
            return false;
        }

        return Carbon::parse($this->expired_at)->startOfDay()->lt(now()->startOfDay());
    }

    public function isExpiringSoon(int $days = 30): bool
    {
        if (! $this->expired_at || $this->isExpired()) {
            return false;
        }

        $today = now()->startOfDay();
        $deadline = now()->addDays($days)->endOfDay();

        return Carbon::parse($this->expired_at)->between($today, $deadline);
    }
}