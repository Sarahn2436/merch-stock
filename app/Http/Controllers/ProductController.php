<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Enums\ProductCategory;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('sku', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when($request->category, function ($query, $category) {
                $query->where('category', $category);
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $categories = ProductCategory::cases();

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = ProductCategory::cases();
        return view('products.create', compact('categories'));
    }

  public function store(StoreProductRequest $request)
{
    Product::create($request->validated());

    return redirect()->route('products.index')
        ->with('success', 'Product created successfully.');
}

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Product $product)
    {
        $product->load(['suppliers', 'warehouses']);

        $allSuppliers = \App\Models\Supplier::orderBy('name')->get();
        $allWarehouses = \App\Models\Warehouse::orderBy('name')->get();
        $movementTypes = \App\Enums\MovementType::standardCases();

        $movements = $product->stockMovements()
            ->with(['warehouse', 'user'])
            ->when($request->warehouse_id, function ($query, $warehouseId) {
                $query->where('warehouse_id', $warehouseId);
            })
            ->latest()
            ->get();

        return view('products.view', compact(
            'product',
            'allSuppliers',
            'allWarehouses',
            'movementTypes',
            'movements'
        ));
    }

    public function edit(Product $product)
    {
        $categories = ProductCategory::cases();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
  public function update(UpdateProductRequest $request, Product $product)
{
    $product->update($request->validated());

    return redirect()->route('products.index')
        ->with('success', 'Product updated successfully.');
}


    /**
     * Remove the specified resource from storage.
     */
public function destroy(Product $product)
{
    $product->delete();

    return redirect()->route('products.index')
        ->with('success', 'Product deleted successfully.');
}

public function attachSupplier(Request $request, Product $product)
{
    $validated = $request->validate([
        'supplier_id' => ['required', 'exists:suppliers,id'],
        'cost_price' => ['required', 'numeric', 'min:0'],
        'lead_time_days' => ['required', 'integer', 'min:1'],
    ]);
      $product->suppliers()->syncWithoutDetaching([
        $validated['supplier_id'] => [
            'cost_price' => $validated['cost_price'],
            'lead_time_days' => $validated['lead_time_days'],
        ],
    ]);
    return back()->with('success', 'Supplier attached to product.');
}

public function detachSupplier(Product $product, \App\Models\Supplier $supplier)
{
    $product->suppliers()->detach($supplier->id);

    return back()->with('success', 'Supplier removed from product.');
}

}