@extends('layouts.app')

@section('content')
<style>
    .form-container {
        max-width: 720px;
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
        padding: 1.75rem;
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    @media (max-width: 600px) {
        .form-row {
            grid-template-columns: 1fr;
        }
    }

    .form-label {
        display: block;
        font-size: 0.85rem;
        font-weight: 700;
        color: #374151;
        margin-bottom: 0.4rem;
    }

    .form-input,
    .form-select,
    .form-textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 0.55rem 0.85rem;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 0.875rem;
        font-family: inherit;
        color: #1b1b1b;
        background-color: #fff;
    }

    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
        outline: none;
        border-color: #333;
    }

    .form-input.is-invalid,
    .form-select.is-invalid,
    .form-textarea.is-invalid {
        border-color: #dc2626;
    }

    .error-text {
        color: #dc2626;
        font-size: 0.8rem;
        margin: 0.35rem 0 0;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 0.75rem;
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

    .btn-cancel {
        background-color: transparent;
        color: #666;
        text-decoration: underline;
        padding: 0.55rem 0.5rem;
    }

    .btn-cancel:hover {
        color: #1b1b1b;
    }
</style>

<div class="form-container">

    <div class="page-header">
        <h2>{{ __('Add New Product') }}</h2>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('products.store') }}">
            @csrf

            <div class="form-group">
                <label for="sku" class="form-label">SKU</label>
                <input type="text"
                       id="sku"
                       name="sku"
                       value="{{ old('sku') }}"
                       placeholder="e.g. MERCH-101AB"
                       class="form-input @error('sku') is-invalid @enderror">
                @error('sku')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="name" class="form-label">Name</label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="e.g. Black Logo Hoodie"
                       class="form-input @error('name') is-invalid @enderror">
                @error('name')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="category" class="form-label">Category</label>
                <select id="category"
                        name="category"
                        class="form-select @error('category') is-invalid @enderror">
                    <option value="">Select a category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->value }}" @selected(old('category') === $category->value)>
                            {{ $category->value }}
                        </option>
                    @endforeach
                </select>
                @error('category')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea id="description"
                          name="description"
                          rows="3"
                          placeholder="Optional product details..."
                          class="form-textarea @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="unit_price" class="form-label">Unit Price (£)</label>
                    <input type="number"
                           step="0.01"
                           id="unit_price"
                           name="unit_price"
                           value="{{ old('unit_price') }}"
                           placeholder="0.00"
                           class="form-input @error('unit_price') is-invalid @enderror">
                    @error('unit_price')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="reorder_level" class="form-label">Reorder Level</label>
                    <input type="number"
                           id="reorder_level"
                           name="reorder_level"
                           value="{{ old('reorder_level') }}"
                           placeholder="10"
                           class="form-input @error('reorder_level') is-invalid @enderror">
                    @error('reorder_level')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('products.index') }}" class="btn btn-cancel">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Product</button>
            </div>
        </form>
    </div>

</div>
@endsection
