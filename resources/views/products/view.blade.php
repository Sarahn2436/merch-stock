@extends('layouts.app')

@section('content')
<style>
        .show-container {
        max-width: 720px;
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

    .header-actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .card {
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        padding: 1.75rem;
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

    .card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1.75rem;
        padding-top: 1.25rem;
        border-top: 1px solid #f3f4f6;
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
        <div class="header-actions">
            <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">
                Edit Product
            </a>
        </div>
    </div>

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

        <div class="card-footer">
            <a href="{{ route('products.index') }}" class="back-link">
                &larr; Back to Products
            </a>

            <form action="{{ route('products.destroy', $product) }}"
                  method="POST"
                  onsubmit="return confirm('Delete this product?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete Product</button>
            </form>
        </div>
    </div>

</div>
@endsection