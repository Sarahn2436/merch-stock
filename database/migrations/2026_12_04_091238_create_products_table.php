<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('sku')->unique(); // sku stands for Stock Keeping Unit - a code used to identify and track products in inventory
        $table->string('name');
        $table->string('category');
        $table->text('description')->nullable();
        $table->decimal('unit_price', 10, 2);
        $table->integer('reorder_level'); //the amount of the product left before it's being reordered again
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
