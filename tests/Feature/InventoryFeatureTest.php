<?php

namespace Tests\Feature;

use App\Enums\MovementType;
use App\Enums\ProductCategory;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryFeatureTest extends TestCase
{
    use RefreshDatabase;
    public function test_guest_is_redirected_to_login():void
    {
        $response = $this->get ('/products');
        $response->assertRedirect('/login');
    }

  public function test_login_with_wrong_password_fails(): void
    {
        $user = User::factory()->create([
            'email' => 'warehouse@example.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->post('/login', [
            'email' => 'warehouse@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors();
        $this->assertGuest();
    }
    public function test_signed_in_user_can_create_a_product(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/products', [
            'sku' => 'TEST-01',
            'name' => 'Test',
            'category' => ProductCategory::Apparel->value,
            'description' => 'Test',
            'unit_price' => 35.00,
            'reorder_level' => 10,
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'sku' => 'TEST-01',
        ]);
    }
    public function test_invalid_peoduct_is_rejected():void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->post('/products',[
            'sku' => '',
            'name'=> '',
            'category' => 'invalidcategory',
            'unit_price' => -5,
            'reorder_level' => -1
        ]);
        $response->assertSessionHasErrors(['sku', 'name', 'category', 'unit_price', 'reorder_level']);
        $this->assertDatabaseCount('products', 0);
    }
    public function test_sold_movement_larger_than_warehouse_stock_is_rejected_and_stock_does_not_change(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $warehouse = Warehouse::create([
            'name' => 'Main Hub',
            'code' => 'MAIN',
            'address' => 'Leeds',
        ]);

        $product->warehouses()->attach($warehouse->id, ['quantity' => 5]);

        $response = $this->actingAs($user)->post(route('products.movements.store', $product), [
            'warehouse_id' => $warehouse->id,
            'type' => MovementType::Sold->value,
            'quantity' => 10,
            'note' => 'Large order',
        ]);

        $response->assertSessionHasErrors('quantity');
        $this->assertDatabaseHas('product_warehouse', [
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => 5,
        ]);
        $this->assertDatabaseCount('stock_movements', 0);
    }
    public function test_transfer_moves_quantity_from_one_warehouse_to_another(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $main = Warehouse::create(['name' => 'Main Hub', 'code' => 'MAIN', 'address' => 'Leeds']);
        $north = Warehouse::create(['name' => 'North Depot', 'code' => 'NORTH', 'address' => 'Newcastle']);

        $product->warehouses()->attach($main->id, ['quantity' => 20]);
        $product->warehouses()->attach($north->id, ['quantity' => 5]);

        $response = $this->actingAs($user)->post(route('products.transfers.store', $product), [
            'from_warehouse_id' => $main->id,
            'to_warehouse_id' => $north->id,
            'quantity' => 8,
            'note' => 'Restocking North Depot',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('product_warehouse', [
            'product_id' => $product->id,
            'warehouse_id' => $main->id,
            'quantity' => 12,
        ]);
        $this->assertDatabaseHas('product_warehouse', [
            'product_id' => $product->id,
            'warehouse_id' => $north->id,
            'quantity' => 13,
        ]);
        $this->assertDatabaseCount('stock_movements', 2);
    }
}