<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Warehouse;

class DashboardController extends Controller
{
    public function index()
    {
        // low stock products and which warehouse theyr'e in
      $lowStockProducts = Product::lowStock()
            ->with('warehouses')
            ->get()
            ->map(function ($product) {
                $lowWarehouses = $product->warehouses->filter(function ($warehouse) use ($product) {
                    return $warehouse->pivot->quantity <= $product->reorder_level;
                });
                $product->setRelation('warehouses', $lowWarehouses);
                return $product;
            });

        // sotock value for each warehouse and across all waregouses
        $warehouses = Warehouse::with('products')->get()->map(function ($warehouse) {
            $warehouse->stock_value = $warehouse->products->sum(function ($product) {
                return $product->pivot->quantity * $product->unit_price;
            });
            $warehouse->total_units = $warehouse->products->sum('pivot.quantity');
            return $warehouse;
        });
        $totalStockValue = $warehouses->sum('stock_value');

        // 10 latest stock movemetns
        $latestMovements = StockMovement::with(['product', 'warehouse', 'user'])
        ->latest()
        ->take(10)
        ->get();
        return view('layouts.dashboard', compact(
            'lowStockProducts',
            'warehouses',
            'totalStockValue',
            'latestMovements'
        ));
        }
    }