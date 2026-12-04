<!-- content for suppliers page-->
@extends('layouts.app')


@section('title', __("Suppliers"))

@section('content')

<style>
    .suppliers-container {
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

    .table-wrapper {
        overflow-x: auto;
    }

    .suppliers-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .suppliers-table th {
        background-color: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        padding: 0.85rem 1.25rem;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #4b5563;
    }

    .suppliers-table td {
        padding: 0.9rem 1.25rem;
        border-bottom: 1px solid #f3f4f6;
        font-size: 0.9rem;
        color: #1b1b1b;
    }

    .suppliers-table tbody tr:hover {
        background-color: #f9fafb;
    }

    .suppliers-table tbody tr:last-child td {
        border-bottom: none;
    }

    .supplier-name {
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
</style>
    <div class="suppliers-container">

    <div class="page-header">
        <h2>{{ __('Suppliers') }}</h2>
        <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
            + Add Supplier
        </a>
    </div>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="table-wrapper">
            <table class="suppliers-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Supplied Products</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($suppliers as $supplier)
                        <tr>
                            <td class="supplier-name">{{ $supplier->name }}</td>
                            <td>{{ $supplier->email }}</td>
                            <td>{{ $supplier->phone ?: '—' }}</td>
                            <td>
                                <span class="badge">{{ $supplier->products_count ?? $supplier->products->count() }} products</span>
                            </td>
                            <td class="actions-cell">
                                <a href="{{ route('suppliers.show', $supplier) }}" class="action-link link-view">View</a>
                                <a href="{{ route('suppliers.edit', $supplier) }}" class="action-link link-edit">Edit</a>
                                <form action="{{ route('suppliers.destroy', $supplier) }}"
                                      method="POST"
                                      class="inline-form"
                                      onsubmit="return confirm('Delete this supplier?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-link link-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">No suppliers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection