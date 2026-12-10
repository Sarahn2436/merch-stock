<?php

namespace App\Models;

use App\Enums\ProductCategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'name',
        'category',
        'description',
        'unit_price',
        'reorder_level',
    ];

        public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereHas('warehouses', function (Builder $q) {
            $q->whereColumn('product_warehouse.quantity', '<=', 'products.reorder_level');
        });
    }


    protected function casts(): array
    {
        return [
            'category' => ProductCategory::class,
        ];
    }

    public function suppliers(): BelongsToMany
{
    return $this->belongsToMany(Supplier::class)
        ->withPivot('cost_price', 'lead_time_days')
        ->withTimestamps();
}

public function warehouses(): BelongsToMany
{
    return $this->belongsToMany(Warehouse::class)
        ->withPivot('quantity')
        ->withTimestamps();
}

}
