<?php

namespace App\Models;

use App\Enums\ProductCategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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

    protected function casts(): array
    {
        return [
            'category' => ProductCategory::class,
        ];
    }
}
