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

    .detail-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    @media (max-width: 600px) {
        .detail-row {
            grid-template-columns: 1fr;
        }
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

    .products-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .products-table th {
        background-color: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        padding: 0.75rem 1rem;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #4b5563;
    }

    .products-table td {
        padding: 0.85rem 1rem;
        border-bottom: 1px solid #f3f4f6;
        font-size: 0.9rem;
        color: #1b1b1b;
    }

    .products-table tbody tr:last-child td {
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

    .text-right {
        text-align: right;
    }

    .empty-state {
        text-align: center;
        padding: 1.5rem 1rem;
        color: #6b7280;
        font-size: 0.9rem;
    }

    .footer-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .btn {
        display: inline-block;
        padding: 0.55rem 1.1rem;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-family: inherit;
        transition: background-color 0.15s ease;
    }

    .btn-primary {
        background-color: #333;
        color: #f2f2f2;
    }

    .btn-primary:hover {
        background-color: #555;
    }

    .btn-danger {
        background-color: #dc2626;
        color: #ffffff;
    }

    .btn-danger:hover {
        background-color: #b91c1c;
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
        <h2>{{ $supplier->name }}</h2>
        <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-primary">
            Edit Supplier
        </a>
    </div>

    <div class="card">
        <div class="detail-row">
            <div>
                <span class="detail-label">Email</span>
                <p class="detail-value">{{ $supplier->email }}</p>
            </div>
            <div>
                <span class="detail-label">Phone</span>
                <p class="detail-value">{{ $supplier->phone ?: 'No phone provided.' }}</p>
            </div>
        </div>
    </div>

    <div class="card">
        <h3 class="card-title">Products Supplied ({{ $supplier->products->count() }})</h3>
        <div class="table-wrapper">
            <table class="products-table">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Product</th>
                        <th class="text-right">Cost Price</th>
                        <th class="text-right">Lead Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($supplier->products as $product)
                        <tr>
                            <td class="sku-cell">{{ $product->sku }}</td>
                            <td>
                                <a href="{{ route('products.show', $product) }}" class="product-link">
                                    {{ $product->name }}
                                </a>
                            </td>
                            <td class="text-right">£{{ number_format($product->pivot->cost_price, 2) }}</td>
                            <td class="text-right">{{ $product->pivot->lead_time_days }} days</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">No products linked to this supplier yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="footer-actions">
        <a href="{{ route('suppliers.index') }}" class="back-link">
            &larr; Back to Suppliers
        </a>

        <form action="{{ route('suppliers.destroy', $supplier) }}"
              method="POST"
              onsubmit="return confirm('Delete this supplier?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete Supplier</button>
        </form>
    </div>

</div>
@endsection
