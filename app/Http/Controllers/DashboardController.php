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
                /** @var Product $product */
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

        // for chart
        // calculatr total stock value overlast seven days.
        $sevenDaysAgo = now()->subDays(6)->startOfDay();

        // quantity * unit_price by date ('Y-m-d')
        $dailyValueChanges = StockMovement::with('product')
            ->where('created_at', '>=', $sevenDaysAgo)
            ->get()
            ->groupBy(fn ($movement) => $movement->created_at->format('Y-m-d'))
            ->map(fn ($dayMovements) => $dayMovements->sum(function ($m) {
                return $m->quantity * ($m->product->unit_price ?? 0);
            }));

        $chartLabels = [];
        $chartData = [];
        $runningValue = $totalStockValue;

        // loops backwards from today t osix days ago
        for ($i = 0; $i <= 6; $i++) {
            $date = now()->subDays($i);
            $dateKey = $date->format('Y-m-d');

            array_unshift($chartLabels, $date->format('M d'));
            array_unshift($chartData, round($runningValue, 2));

            // subtract today's net change to get the total stock value of the previous day
            $runningValue -= ($dailyValueChanges[$dateKey] ?? 0);
        }

        return view('layouts.dashboard', compact(
            'lowStockProducts',
            'warehouses',
            'totalStockValue',
            'latestMovements',
            'chartData',
            'chartLabels'
        ));

    }
    public function reorderReport()
{
    $lowStockProducts = Product::lowStock()
        ->with(['warehouses', 'suppliers'])
        ->get()
        ->map(function ($product) {
            // Find the cheapest supplier
            $product->cheapest_supplier = $product->suppliers
                ->sortBy('pivot.cost_price')
                ->first();

            // Keep only the warehouses at or below reorder_level
            $lowWarehouses = $product->warehouses->filter(function ($warehouse) use ($product) {
                return $warehouse->pivot->quantity <= $product->reorder_level;
            })->map(function ($warehouse) use ($product) {
                // Quantity needed to get above reorder_level
                $warehouse->needed_qty = ($product->reorder_level - $warehouse->pivot->quantity) + 10;
                return $warehouse;
            });
            /** @var Product $product */
            $product->setRelation('warehouses', $lowWarehouses);
            return $product;
        });

    return view('reports.reorder', compact('lowStockProducts'));
}
}