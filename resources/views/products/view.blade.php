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

    <!-- product details -->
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

    <!-- Stock by wrehouse -->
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
                        <tr>
                            <td colspan="2">Total Stock Across All Warehouses</td>
                            <td class="text-right">{{ $product->warehouses->sum('pivot.quantity') }} units</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>



    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">

        <!-- Record stock ,ovement -->
        <div class="card" style="margin-bottom: 0;">
            <h3 class="card-title">Record Stock Movement</h3>
            <form method="POST" action="{{ route('products.movements.store', $product) }}">
                @csrf

                <div style="margin-bottom: 1rem;">
                    <label for="warehouse_id" class="attach-label" style="display: block; margin-bottom: 0.35rem;">Warehouse</label>
                    <select id="warehouse_id" name="warehouse_id" class="form-select" style="width: 100%;">
                        <option value="">Select warehouse...</option>
                        @foreach ($allWarehouses as $warehouse)
                            <option value="{{ $warehouse->id }}" @selected(old('warehouse_id') == $warehouse->id)>
                                {{ $warehouse->name }} ({{ $warehouse->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom: 1rem;">
                    <label for="type" class="attach-label" style="display: block; margin-bottom: 0.35rem;">Movement Type</label>
                    <select id="type" name="type" class="form-select" style="width: 100%;">
                        <option value="">Select type...</option>
                        @foreach ($movementTypes as $movementType)
                            <option value="{{ $movementType->value }}" @selected(old('type') === $movementType->value)>
                                {{ $movementType->value }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom: 1rem;">
                    <label for="quantity" class="attach-label" style="display: block; margin-bottom: 0.35rem;">Quantity (negative only for downward Adjustment)</label>
                    <input type="number" id="quantity" name="quantity" value="{{ old('quantity') }}" placeholder="e.g. 10" class="form-input" style="width: 100%; box-sizing: border-box;">
                </div>

                <div style="margin-bottom: 1.25rem;">
                    <label for="note" class="attach-label" style="display: block; margin-bottom: 0.35rem;">Note (Optional)</label>
                    <input type="text" id="note" name="note" value="{{ old('note') }}" placeholder="e.g. Supplier delivery #104" class="form-input" style="width: 100%; box-sizing: border-box;">
                </div>

                <button type="submit" class="btn btn-primary">Record Movement</button>
            </form>
        </div>

        <!-- Transfer between warehouses -->
        <div class="card" style="margin-bottom: 0;">
            <h3 class="card-title">Transfer Between Warehouses</h3>
            <form method="POST" action="{{ route('products.transfers.store', $product) }}">
                @csrf

                <div style="margin-bottom: 1rem;">
                    <label for="from_warehouse_id" class="attach-label" style="display: block; margin-bottom: 0.35rem;">From Warehouse</label>
                    <select id="from_warehouse_id" name="from_warehouse_id" class="form-select" style="width: 100%;">
                        <option value="">Select source warehouse...</option>
                        @foreach ($allWarehouses as $warehouse)
                            <option value="{{ $warehouse->id }}" @selected(old('from_warehouse_id') == $warehouse->id)>
                                {{ $warehouse->name }} ({{ $warehouse->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom: 1rem;">
                    <label for="to_warehouse_id" class="attach-label" style="display: block; margin-bottom: 0.35rem;">To Warehouse</label>
                    <select id="to_warehouse_id" name="to_warehouse_id" class="form-select" style="width: 100%;">
                        <option value="">Select destination warehouse...</option>
                        @foreach ($allWarehouses as $warehouse)
                            <option value="{{ $warehouse->id }}" @selected(old('to_warehouse_id') == $warehouse->id)>
                                {{ $warehouse->name }} ({{ $warehouse->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom: 1rem;">
                    <label for="transfer_quantity" class="attach-label" style="display: block; margin-bottom: 0.35rem;">Quantity to Transfer</label>
                    <input type="number" min="1" id="transfer_quantity" name="quantity" value="{{ old('quantity') }}" placeholder="e.g. 5" class="form-input" style="width: 100%; box-sizing: border-box;">
                </div>

                <div style="margin-bottom: 1.25rem;">
                    <label for="transfer_note" class="attach-label" style="display: block; margin-bottom: 0.35rem;">Note (Optional)</label>
                    <input type="text" id="transfer_note" name="note" value="{{ old('note') }}" placeholder="e.g. Restocking North Depot" class="form-input" style="width: 100%; box-sizing: border-box;">
                </div>

                <button type="submit" class="btn btn-primary">Transfer Stock</button>
            </form>
        </div>
    </div>

 <!-- 4. Stock Movement History -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1rem;">
            <h3 class="card-title" style="margin-bottom: 0;">Stock Movement History</h3>

            <div style="display: flex; gap: 0.5rem; align-items: center;">
                <form method="GET" action="{{ route('products.show', $product) }}">
                    <select name="warehouse_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All Warehouses</option>
                        @foreach ($allWarehouses as $warehouse)
                            <option value="{{ $warehouse->id }}" @selected(request('warehouse_id') == $warehouse->id)>
                                {{ $warehouse->name }} ({{ $warehouse->code }})
                            </option>
                        @endforeach
                    </select>
                </form>

                <a href="{{ route('products.movements.export', ['product' => $product, 'warehouse_id' => request('warehouse_id')]) }}"
                   class="btn btn-primary">
                    Export CSV
                </a>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Warehouse</th>
                        <th>Type</th>
                        <th class="text-right">Qty</th>
                        <th>Recorded By</th>
                        <th>Note</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movements as $movement)
                        <tr>
                            <td>{{ $movement->created_at->format('d M Y, H:i') }}</td>
                            <td>
                                <span class="code-badge">{{ $movement->warehouse->code }}</span>
                                {{ $movement->warehouse->name }}
                            </td>
                            <td>
                                <span class="badge">{{ $movement->type->value }}</span>
                            </td>
                            <td class="text-right" style="font-weight: 700; color: {{ $movement->quantity > 0 ? '#065f46' : '#dc2626' }};">
                                {{ $movement->quantity > 0 ? '+' . $movement->quantity : $movement->quantity }}
                            </td>
                            <td>{{ $movement->user->name }}</td>
                            <td>{{ $movement->note ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">No stock movements recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
     <!-- Suppliers -->
    <div class="card">
        <h3 class="card-title">Suppliers</h3>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Supplier</th>
                        <th class="text-right">Cost Price</th>
                        <th class="text-right">Lead Time</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($product->suppliers as $supplier)
                        <tr>
                            <td>
                                <a href="{{ route('suppliers.show', $supplier) }}" class="text-link">
                                    {{ $supplier->name }}
                                </a>
                            </td>
                            <td class="text-right">£{{ number_format($supplier->pivot->cost_price, 2) }}</td>
                            <td class="text-right">{{ $supplier->pivot->lead_time_days }} days</td>
                            <td class="text-right">
                                <form action="{{ route('products.suppliers.detach', [$product, $supplier]) }}"
                                      method="POST"
                                      onsubmit="return confirm('Remove this supplier from the product?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link-delete">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">No suppliers attached to this product yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <form method="POST" action="{{ route('products.suppliers.attach', $product) }}" class="attach-form">
            @csrf
            <div class="attach-field grow">
                <label for="supplier_id" class="attach-label">Supplier</label>
                <select id="supplier_id" name="supplier_id" class="form-select">
                    <option value="">Choose supplier...</option>
                    @foreach ($allSuppliers as $supplier)
                        <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>
                            {{ $supplier->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="attach-field">
                <label for="cost_price" class="attach-label">Cost Price (£)</label>
                <input type="number"
                       step="0.01"
                       id="cost_price"
                       name="cost_price"
                       value="{{ old('cost_price') }}"
                       placeholder="0.00"
                       class="form-input"
                       style="width: 120px;">
            </div>

            <div class="attach-field">
                <label for="lead_time_days" class="attach-label">Lead Time (Days)</label>
                <input type="number"
                       id="lead_time_days"
                       name="lead_time_days"
                       value="{{ old('lead_time_days') }}"
                       placeholder="7"
                       class="form-input"
                       style="width: 120px;">
            </div>

            <button type="submit" class="btn btn-primary">Attach Supplier</button>
        </form>
    </div>

    <div class="footer-actions">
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
@endsection