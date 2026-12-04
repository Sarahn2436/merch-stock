<?php

namespace Database\Factories;

use App\Enums\ProductCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $items = [
            'Product1',
            'Product2',
            'Product3',
            'Product4',
            'Product5',
            'Product6',
            'Product7',
            'Product8',
        ];

        return [
            'sku' => strtoupper(fake()->unique()->bothify('MERCH-###??')),
            'name' => fake()->randomElement($items) . ' - ' . fake()->colorName(),
            'category' => fake()->randomElement(ProductCategory::cases()),
            'description' => fake()->sentence(),
            'unit_price' => fake()->randomFloat(2, 5, 120),
            'reorder_level' => fake()->numberBetween(5, 50),
        ];
    }
}

