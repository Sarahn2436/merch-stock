<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;

class WarehouseController extends Controller
{
    public function index()
    {
        $warehouses = Warehouse::withCount('products')->get();
        return view('warehouses.index', compact('warehouses'));
    }

    public function show(Warehouse $warehouse)
    {
        $warehouse->load('products');
        return view('warehouses.show', compact('warehouse'));
    }
}
