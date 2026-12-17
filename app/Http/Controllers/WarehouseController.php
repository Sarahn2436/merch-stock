<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;

class WarehouseController extends Controller
{
    public function index()
    {
        $warehouse = Warehouse::withCount('products')->get();
        return view('layouts.warehouses.index', compact('warehouse'));
    }

    public function show(Warehouse $warehouse)
    {
        $warehouse->load('products');
        return view('layouts.warehouses.show', compact('warehouse'));
    }

    public function destroy(Warehouse $warehouse)
{
    $totalStock = $warehouse->products()->sum('product_warehouse.quantity');

    if ($totalStock > 0) {
        return back()->with('error', "Cannot delete {$warehouse->name} because it still holds {$totalStock} units of stock.");
    }

    $warehouse->delete();

    return redirect()->route('warehouse.index')
        ->with('success', 'Warehouse deleted successfully.');
}
}
