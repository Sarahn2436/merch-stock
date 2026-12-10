@extends('layouts.app')

@section('content')
<style>
    .warehouses-container {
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

    .card {
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        margin-bottom: 1.5rem;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .warehouses-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .warehouses-table th {
        background-color: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        padding: 0.85rem 1.25rem;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #4b5563;
    }

    .warehouses-table td {
        padding: 0.9rem 1.25rem;
        border-bottom: 1px solid #f3f4f6;
        font-size: 0.9rem;
        color: #1b1b1b;
    }

    .warehouses-table tbody tr:hover {
        background-color: #f9fafb;
    }

    .warehouses-table tbody tr:last-child td {
        border-bottom: none;
    }

    .code-badge {
        font-family: monospace;
        font-size: 0.8rem;
        font-weight: 700;
        padding: 0.2rem 0.55rem;
        border-radius: 4px;
        background-color: #1b1b1b;
        color: #ffffff;
    }

    .warehouse-name {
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

    .action-link {
        font-size: 0.85rem;
        font-weight: 600;
        color: #2563eb;
        text-decoration: none;
    }

    .action-link:hover {
        text-decoration: underline;
    }

    .empty-state {
        text-align: center;
        padding: 2.5rem 1rem;
        color: #6b7280;
    }
</style>

<div class="warehouses-container">

    <div class="page-header">
        <h2>Warehouses</h2>
    </div>

    <div class="card">
        <div class="table-wrapper">
            <table class="warehouses-table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Warehouse Name</th>
                        <th>Address</th>
                        <th>Products Stocked</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($warehouse as $item)
                        <tr>
                            <td><span class="code-badge">{{ $item->code }}</span></td>
                            <td class="warehouse-name">{{ $item->name }}</td>
                            <td>{{ $item->address ?: '—' }}</td>
                            <td>
                                <span class="badge">{{ $item->products_count ?? $item->products->count() }} lines</span>
                            </td>
                            <td class="text-right">
                                <a href="{{ route('warehouse.show', $item) }}" class="action-link">View Stock</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">No warehouses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection