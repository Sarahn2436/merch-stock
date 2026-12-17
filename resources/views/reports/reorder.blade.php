@extends('layouts.app')

@section('content')
<style>
    .report-container { max-width: 1200px; margin: 2rem auto; padding: 0 1.5rem; font-family: "Lato", sans-serif; }
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
    .page-header h2 { font-size: 1.5rem; font-weight: 700; color: #1b1b1b; margin: 0; }
    .card { background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; box-shadow: 0 1px 2px rgba(0,0,0,0.04); overflow: hidden; }
    .data-table { width: 100%; border-collapse: collapse; text-align: left; }
    .data-table th { background: #f9fafb; border-bottom: 1px solid #e5e7eb; padding: 0.85rem 1.25rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #4b5563; }
    .data-table td { padding: 0.9rem 1.25rem; border-bottom: 1px solid #f3f4f6; font-size: 0.9rem; color: #1b1b1b; }
    .text-right { text-align: right; }
    .qty-low { color: #dc2626; font-weight: 700; }
    .qty-needed { color: #065f46; font-weight: 700; }
    .text-link { font-weight: 600; color: #2563eb; text-decoration: none; }
    .text-link:hover { text-decoration: underline; }
</style>

<div class="report-container">
    <div class="page-header">
        <h2>Reorder Report</h2>
    </div>

    <div class="card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Product</th>
                    <th>Warehouse</th>
                    <th class="text-right">On Hand</th>
                    <th class="text-right">Reorder Level</th>
                    <th class="text-right">Qty Needed</th>
                    <th>Cheapest Supplier</th>
                    <th class="text-right">Est. Restock Cost</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lowStockProducts as $product)
                    @foreach ($product->warehouses as $warehouse)
                        <tr>
                            <td style="font-family: monospace;">{{ $product->sku }}</td>
                            <td><a href="{{ route('products.show', $product) }}" class="text-link">{{ $product->name }}</a></td>
                            <td>{{ $warehouse->name }} ({{ $warehouse->code }})</td>
                            <td class="text-right qty-low">{{ $warehouse->pivot->quantity }}</td>
                            <td class="text-right">{{ $product->reorder_level }}</td>
                            <td class="text-right qty-needed">+{{ $warehouse->needed_qty }}</td>
                            <td>
                                @if ($product->cheapest_supplier)
                                    {{ $product->cheapest_supplier->name }}
                                    (£{{ number_format($product->cheapest_supplier->pivot->cost_price, 2) }})
                                @else
                                    <span style="color: #6b7280;">No supplier linked</span>
                                @endif
                            </td>
                            <td class="text-right">
                                @if ($product->cheapest_supplier)
                                    £{{ number_format($warehouse->needed_qty * $product->cheapest_supplier->pivot->cost_price, 2) }}
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 2rem; color: #6b7280;">No products currently require reordering.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection