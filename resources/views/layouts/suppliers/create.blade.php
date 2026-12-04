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

    .form-label {
        display: block;
        font-size: 0.85rem;
        font-weight: 700;
        color: #374151;
        margin-bottom: 0.4rem;
    }

    .form-input {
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

    .form-input:focus {
        outline: none;
        border-color: #333;
    }

    .form-input.is-invalid {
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
        <h2>{{ __('Add New Supplier') }}</h2>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('suppliers.store') }}">
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">Supplier Name</label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="e.g. Leeds Blank Apparel Ltd"
                       class="form-input @error('name') is-invalid @enderror">
                @error('name')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="orders@supplier.co.uk"
                       class="form-input @error('email') is-invalid @enderror">
                @error('email')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="phone" class="form-label">Phone</label>
                <input type="text"
                       id="phone"
                       name="phone"
                       value="{{ old('phone') }}"
                       placeholder="Optional phone number"
                       class="form-input @error('phone') is-invalid @enderror">
                @error('phone')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('suppliers.index') }}" class="btn btn-cancel">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Supplier</button>
            </div>
        </form>
    </div>

</div>
@endsection
