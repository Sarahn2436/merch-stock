@extends('layouts.app')

@section('content')
<style>
    .show-container {
        max-width: 960px;
        margin: 2rem auto;
        padding: 0 1.5rem;
        font-family: "Lato", sans-serif;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .page-header h2 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1b1b1b;
        margin: 0;
    }

    .code-badge {
        font-family: monospace;
        font-size: 0.85rem;
        font-weight: 700;
        padding: 0.25rem 0.6rem;
        border-radius: 4px;
        background-color: #1b1b1b;
        color: #ffffff;
        vertical-align: middle;
        margin-left: 0.5rem;
    }

    .card {
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        padding: 1.75rem;
        margin-bottom: 1.5rem;
    }

    .card-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1b1b1b;
        margin: 0 0 1rem;
    }

    .detail-label {
        display: block;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #6b7280;
        margin-bottom: 0.35rem;
    }

    .detail-value {
        font-size: 0.95rem;
        color: #1b1b1b;
        margin: 0;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .stock-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .stock-table th {
        background-color: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        padding: 0.75rem 1rem;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #4b5563;
    }

    .stock-table td {
        padding: 0.85rem 1rem;
        border-bottom: 1px solid #f3f4f6;
        font-size: 0.9rem;
        color: #1b1b1b;
    }

    .stock-table tbody tr:last-child td {
        border-bottom: none;
    }

    .sku-cell {
        font-family: monospace;
        font-size: 0.85rem;
        color: #4b5563;
    }

    .product-link {
        font-weight: 600;
        color: #2563eb;
        text-decoration: none;
    }

    .product-link:hover {
        text-decoration: underline;
    }

    .badge {
        display: inline-block;
        padding: 0.2rem 0.6rem;
        font-size: 0.75rem;
        font-weight: 600;
        border-radius: 999px;
        background-color: #f3f4f6;
        color: #374151;
    }

    .qty-cell {
        font-weight: 700;
    }

    .qty-low {
        color: #dc2626;
    }

    .text-right {
        text-align: right;
    }

    .empty-state {
        text-align: center;
        padding: 1.5rem 1rem;
        color: #6b7280;
        font-size: 0.9rem;
    }

    .back-link {
        font-size: 0.875rem;
        font-weight: 600;
        color: #4b5563;
        text-decoration: none;
    }

    .back-link:hover {
        color: #1b1b1b;
        text-decoration: underline;
    }
</style>

<div class="show-container">

    <div class="page-header">
        <h2>
            {{ $warehouse->name }}
            <span class="code-badge">{{ $warehouse->code }}</span>
        </h2>
    </div>

    <div class="card">
        <span class="detail-label">Location Address</span>
        <p class="detail-value">{{ $warehouse->address ?: 'No address recorded.' }}</p>
    </div>

    <div class="card">
        <h3 class="card-title">Inventory at {{ $warehouse->name }}</h3>
        <div class="table-wrapper">
            <table class="stock-table">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th class="text-right">Quantity On Hand</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($warehouse->products as $product)
                        <tr>
                            <td class="sku-cell">{{ $product->sku }}</td>
                            <td>
                                <a href="{{ route('products.show', $product) }}" class="product-link">
                                    {{ $product->name }}
                                </a>
                            </td>
                            <td>
                                <span class="badge">{{ $product->category->value }}</span>
                            </td>
                            <td class="text-right qty-cell {{ $product->pivot->quantity <= $product->reorder_level ? 'qty-low' : '' }}">
                                {{ $product->pivot->quantity }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">No stock recorded in this warehouse yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <a href="{{ route('warehouse.index') }}" class="back-link">
            &larr; Back to Warehouses
        </a>
    </div>

</div>
@endsection
