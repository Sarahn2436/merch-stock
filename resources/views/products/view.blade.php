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

    .alert-success {
        background-color: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        padding: 0.85rem 1rem;
        border-radius: 6px;
        margin-bottom: 1.5rem;
        font-size: 0.9rem;
    }

    .alert-error {
        background-color: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        padding: 0.85rem 1rem;
        border-radius: 6px;
        margin-bottom: 1.5rem;
        font-size: 0.9rem;
    }

    .card {
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        padding: 1.75rem;
        margin-bottom: 1.5rem;
    }

    .card-header-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .card-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1b1b1b;
        margin: 0 0 1rem;
    }

    .card-header-flex .card-title {
        margin-bottom: 0;
    }

    .detail-group {
        margin-bottom: 1.25rem;
    }

    .detail-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        padding-top: 1.25rem;
        border-top: 1px solid #f3f4f6;
    }

    .two-col-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    @media (max-width: 768px) {
        .detail-row,
        .two-col-grid {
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
        line-height: 1.5;
    }

    .sku-value {
        font-family: monospace;
        font-size: 0.95rem;
        color: #374151;
    }

    .metric-value {
        font-size: 1.15rem;
        font-weight: 700;
        color: #1b1b1b;
        margin: 0;
    }

    .badge {
        display: inline-block;
        padding: 0.25rem 0.65rem;
        font-size: 0.8rem;
        font-weight: 600;
        border-radius: 999px;
        background-color: #f3f4f6;
        color: #374151;
    }

    .badge-in {
        background-color: #ecfdf5;
        color: #065f46;
    }

    .badge-out {
        background-color: #fef2f2;
        color: #991b1b;
    }

    .code-badge {
        font-family: monospace;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.15rem 0.45rem;
        border-radius: 4px;
        background-color: #1b1b1b;
        color: #ffffff;
        margin-right: 0.4rem;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .data-table th {
        background-color: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        padding: 0.75rem 1rem;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #4b5563;
    }

    .data-table td {
        padding: 0.85rem 1rem;
        border-bottom: 1px solid #f3f4f6;
        font-size: 0.9rem;
        color: #1b1b1b;
    }

    .data-table tfoot td {
        background-color: #f9fafb;
        font-weight: 700;
        border-top: 1px solid #e5e7eb;
        border-bottom: none;
    }

    .text-link {
        font-weight: 600;
        color: #2563eb;
        text-decoration: none;
    }

    .text-link:hover {
        text-decoration: underline;
    }

    .link-delete {
        font-size: 0.85rem;
        font-weight: 600;
        color: #dc2626;
        background: none;
        border: none;
        padding: 0;
        cursor: pointer;
        font-family: inherit;
    }

    .link-delete:hover {
        text-decoration: underline;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-label {
        display: block;
        font-size: 0.8rem;
        font-weight: 700;
        color: #374151;
        margin-bottom: 0.35rem;
    }

    .form-input,
    .form-select {
        width: 100%;
        box-sizing: border-box;
        padding: 0.5rem 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 0.875rem;
        font-family: inherit;
        color: #1b1b1b;
        background-color: #fff;
    }

    .form-input:focus,
    .form-select:focus {
        outline: none;
        border-color: #333;
    }

    .attach-form {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        align-items: flex-end;
        margin-top: 1.25rem;
        padding-top: 1.25rem;
        border-top: 1px solid #f3f4f6;
    }

    .attach-field {
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
    }

    .attach-field.grow {
        flex: 1;
        min-width: 200px;
    }

    .text-right {
        text-align: right;
    }

    .qty-positive {
        color: #065f46;
        font-weight: 700;
    }

    .qty-negative {
        color: #dc2626;
        font-weight: 700;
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
        <h2>{{ $product->name }}</h2>
        <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">
            Edit Product
        </a>
    </div>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- 1. product details -->
    <div class="card">
        <div class="detail-group">
            <span class="detail-label">SKU</span>
            <p class="detail-value sku-value">{{ $product->sku }}</p>
        </div>

        <div class="detail-group">
            <span class="detail-label">Category</span>
            <span class="badge">{{ $product->category->value }}</span>
        </div>

        <div class="detail-group">
            <span class="detail-label">Description</span>
            <p class="detail-value">{{ $product->description ?: 'No description provided.' }}</p>
        </div>

        <div class="detail-row">
            <div>
                <span class="detail-label">Unit Price</span>
                <p class="metric-value">£{{ number_format($product->unit_price, 2) }}</p>
            </div>

            <div>
                <span class="detail-label">Reorder Level</span>
                <p class="metric-value">{{ $product->reorder_level }} units</p>
            </div>
        </div>
    </div>

    <!-- 2. Stock by wrehouse -->
    <div class="card">
        <h3 class="card-title">Stock by Warehouse</h3>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Warehouse</th>
                        <th>Adress</th>
                        <th class="text-right">Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($product->warehouses as $warehouse)
                        <tr>
                            <td>
                                <span class="code-badge">{{ $warehouse->code }}</span>
                                <a href="{{ route('warehouse.show', $warehouse) }}" class="text-link">
                                    {{ $warehouse->name }}
                                </a>
                            </td>
                            <td>{{ $warehouse->address ?: '—' }}</td>
                            <td class="text-right {{ $warehouse->pivot->quantity <= $product->reorder_level ? 'qty-negative' : '' }}">
                                {{ $warehouse->pivot->quantity }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-state">No warehouse stock records yet.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($product->warehouses->isNotEmpty())
                    <tfoot>
                @endif
@endsection