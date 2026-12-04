@extends('layouts.app')

@section('content')
<style>
    .products-container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 1.5rem;
        font-family: "Lato", sans-serif;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .page-header h2 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1b1b1b;
        margin: 0;
    }

    .btn {
        display: inline-block;
        padding: 0.55rem 1rem;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }

    .btn-primary {
        background-color: #333;
        color: #f2f2f2;
    }

    .btn-primary:hover {
        background-color: #555;
    }

    .btn-clear {
        background-color: transparent;
        color: #666;
        text-decoration: underline;
        padding: 0.55rem 0.5rem;
    }

    .btn-clear:hover {
        color: #1b1b1b;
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

    .card {
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        margin-bottom: 1.5rem;
    }

    .filter-card {
        padding: 1.25rem;
    }

    .filter-form {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        align-items: center;
    }

    .form-input,
    .form-select {
        padding: 0.55rem 0.85rem;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 0.875rem;
        font-family: inherit;
        color: #1b1b1b;
        background-color: #fff;
    }

    .form-input {
        flex: 1;
        min-width: 220px;
    }

    .form-input:focus,
    .form-select:focus {
        outline: none;
        border-color: #333;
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
        padding: 0.85rem 1.25rem;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #4b5563;
    }

    .products-table td {
        padding: 0.9rem 1.25rem;
        border-bottom: 1px solid #f3f4f6;
        font-size: 0.9rem;
        color: #1b1b1b;
    }

    .products-table tbody tr:hover {
        background-color: #f9fafb;
    }

    .products-table tbody tr:last-child td {
        border-bottom: none;
    }

    .sku-cell {
        font-family: monospace;
        font-size: 0.85rem;
        color: #4b5563;
    }

    .product-name {
        font-weight: 600;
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

    .text-right {
        text-align: right;
    }

    .actions-cell {
        text-align: right;
        white-space: nowrap;
    }

    .action-link {
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        margin-left: 0.75rem;
        background: none;
        border: none;
        padding: 0;
        cursor: pointer;
        font-family: inherit;
    }

    .action-link:hover {
        text-decoration: underline;
    }

    .link-view { color: #2563eb; }
    .link-edit { color: #4f46e5; }
    .link-delete { color: #dc2626; }

    .inline-form {
        display: inline;
    }

    .empty-state {
        text-align: center;
        padding: 2.5rem 1rem;
        color: #6b7280;
    }

    .pagination-wrapper {
        padding: 1rem 1.25rem;
        border-top: 1px solid #e5e7eb;
    }
</style>

<div class="products-container">

    <div class="page-header">
        <h2>{{ __('Products') }}</h2>
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            + Add Product
        </a>
    </div>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Search & Filter Form -->
    <div class="card filter-card">
        <form method="GET" action="{{ route('products.index') }}" class="filter-form">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search by SKU or name..."
                   class="form-input">

            <select name="category" class="form-select">
                <option value="">All Categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->value }}" @selected(request('category') === $category->value)>
                        {{ $category->value }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary">
                Filter
            </button>

            @if (request('search') || request('category'))
                <a href="{{ route('products.index') }}" class="btn btn-clear">
                    Clear
                </a>
            @endif
        </form>
    </div>

    <!-- Products Table -->
    <div class="card">
        <div class="table-wrapper">
            <table class="products-table">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th class="text-right">Unit Price</th>
                        <th class="text-right">Reorder Level</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td class="sku-cell">{{ $product->sku }}</td>
                            <td class="product-name">{{ $product->name }}</td>
                            <td>
                                <span class="badge">{{ $product->category->value }}</span>
                            </td>
                            <td class="text-right">£{{ number_format($product->unit_price, 2) }}</td>
                            <td class="text-right">{{ $product->reorder_level }}</td>
                            <td class="actions-cell">
                                <a href="{{ route('products.show', $product) }}" class="action-link link-view">View</a>
                                <a href="{{ route('products.edit', $product) }}" class="action-link link-edit">Edit</a>
                                <form action="{{ route('products.destroy', $product) }}"
                                      method="POST"
                                      class="inline-form"
                                      onsubmit="return confirm('Delete this product?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-link link-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="pagination-wrapper">
                {{ $products->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
