<?php

namespace Database\Factories;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Supplier>
 */
class SupplierFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    $companies = [
        'Company1',
        'Company2',
        'Company3',
        'Company4',
        'Company5',
        'Company6',
        'Company7',
        'Company8',
    ];

    return [
        'name' => fake()->unique()->randomElement($companies),
        'email' => fake()->unique()->companyEmail(),
        'phone' => fake()->phoneNumber(),
    ];
}
}
