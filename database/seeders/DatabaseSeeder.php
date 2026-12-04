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

    \App\Models\Product::factory(30)->create();

        User::factory()->create([
            'name' => 'Warehouse Staff',
            'email' => 'warehouse@example.com',
            'password' => Hash::make('password123'),
        ]);
    }
}

