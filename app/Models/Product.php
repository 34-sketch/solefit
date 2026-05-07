<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'brand',
        'price',
        'stock',
        'image',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function inventoryLogs(): HasMany
    {
        return $this->hasMany(InventoryLog::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    // Check if product is in stock
    public function inStock(): bool
    {
        return $this->stock > 0;
    }

    // Check if quantity is available
    public function hasStock(int $quantity): bool
    {
        return $this->stock >= $quantity;
    }

    // Deduct stock
    public function deductStock(int $quantity, ?int $orderId = null): void
    {
        $stockBefore = $this->stock;
        $this->decrement('stock', $quantity);
        $this->refresh();

        // Log inventory change
        InventoryLog::create([
            'product_id' => $this->id,
            'order_id' => $orderId,
            'type' => 'out',
            'quantity' => $quantity,
            'stock_before' => $stockBefore,
            'stock_after' => $this->stock,
            'notes' => 'Stock deducted for order',
        ]);
    }

    // Add stock
    public function addStock(int $quantity, ?int $userId = null, ?string $notes = null): void
    {
        $stockBefore = $this->stock;
        $this->increment('stock', $quantity);
        $this->refresh();

        // Log inventory change
        InventoryLog::create([
            'product_id' => $this->id,
            'user_id' => $userId,
            'type' => 'in',
            'quantity' => $quantity,
            'stock_before' => $stockBefore,
            'stock_after' => $this->stock,
            'notes' => $notes ?? 'Stock added',
        ]);
    }
}
