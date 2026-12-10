<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

// seeds the database with one pretend user so the site can be tested, also seeds the products
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
{
    User::factory()->create([
        'name' => 'Warehouse Staff',
        'email' => 'warehouse@example.com',
        'password' => Hash::make('password123'),
    ]);

    // 1. Create 3 warehouses
    $warehouses = collect([
        ['name' => 'Main Hub', 'code' => 'MAIN', 'address' => 'Main address'],
        ['name' => 'North Depot', 'code' => 'NORTH', 'address' => 'North address'],
        ['name' => 'South Depot', 'code' => 'SOUTH', 'address' => 'South address'],
    ])->map(fn ($data) => \App\Models\Warehouse::create($data));

    // 2. Creates the suppliers and products
    $suppliers = \App\Models\Supplier::factory(8)->create();
    $products = \App\Models\Product::factory(50)->create();

    foreach ($products as $product) {
        // Attach 1 to 3 random suppliers
        $randomSuppliers = $suppliers->random(rand(1, 3));
        foreach ($randomSuppliers as $supplier) {
            $product->suppliers()->attach($supplier->id, [
                'cost_price' => round($product->unit_price * 0.55, 2),
                'lead_time_days' => rand(3, 21),
            ]);
        }

        // Attach stock in each warehouse
        foreach ($warehouses as $warehouse) {
            $product->warehouses()->attach($warehouse->id, [
                'quantity' => rand(0, 80),
            ]);
        }
    }
}
}

// to seed database: php artisan migrate:fresh --seed