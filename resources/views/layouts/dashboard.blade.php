<!-- content for dashboard page where overview of the website will be shown -->
{{-- the @extends means you dont have to code a navbar on every page --}}
@extends('layouts.app')

@section('content')
<style>
    .dashboard-container {
        max-width: 1200px;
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

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.25rem;
        margin-bottom: 1.5rem;
    }

    .stat-card {
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        padding: 1.35rem 1.5rem;
    }

    .stat-card.highlight {
        background-color: #1b1b1b;
        border-color: #1b1b1b;
        color: #ffffff;
    }

    .stat-label {
        display: block;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #6b7280;
        margin-bottom: 0.45rem;
    }

    .stat-card.highlight .stat-label {
        color: #d1d5db;
    }

    .stat-value {
        font-size: 1.65rem;
        font-weight: 700;
        color: #1b1b1b;
        margin: 0;
    }

    .stat-card.highlight .stat-value {
        color: #ffffff;
    }

    .stat-sub {
        font-size: 0.8rem;
        color: #6b7280;
        margin: 0.35rem 0 0;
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

    .data-table tbody tr:last-child td {
        border-bottom: none;
    }

    .sku-cell {
        font-family: monospace;
        font-size: 0.85rem;
        color: #4b5563;
    }

    .text-link {
        font-weight: 600;
        color: #2563eb;
        text-decoration: none;
    }

    .text-link:hover {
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

    .badge-low {
        background-color: #fef2f2;
        color: #991b1b;
        margin-right: 0.35rem;
        margin-bottom: 0.2rem;
    }

    .qty-positive {
        color: #065f46;
        font-weight: 700;
    }

    .qty-negative {
        color: #dc2626;
        font-weight: 700;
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
</style>

<div class="dashboard-container">

    <div class="page-header">
        <h2>Inventory Dashboard</h2>
    </div>

    <!-- Stock Value Cards -->
    <div class="stats-grid">
        <div class="stat-card highlight">
            <span class="stat-label">Total Stock Value</span>
            <p class="stat-value">£{{ number_format($totalStockValue, 2) }}</p>
            <p class="stat-sub" style="color: #9ca3af;">Across all {{ $warehouses->count() }} warehouses</p>
        </div>

        @foreach ($warehouses as $warehouse)
            <div class="stat-card">
                <span class="stat-label">{{ $warehouse->name }} ({{ $warehouse->code }})</span>
                <p class="stat-value">£{{ number_format($warehouse->stock_value, 2) }}</p>
                <p class="stat-sub">{{ number_format($warehouse->total_units) }} units in stock</p>
            </div>
        @endforeach
    </div>

  <!-- Low-stock products dropdown -->
    <div class="card">
        <details open class="low-stock-dropdown">
            <summary style="cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center;">
                <h3 class="card-title" style="margin: 0;">
                    Low-Stock Alerts ({{ $lowStockProducts->count() }})
                </h3>
                <span style="font-size: 0.85rem; font-weight: 600; color: #4b5563;">
                    Click to collapse/expand &#9662;
                </span>
            </summary>

            <div class="table-wrapper" style="margin-top: 1rem;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Product</th>
                            <th class="text-right">Reorder Level</th>
                            <th>Low In Warehouse(s)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lowStockProducts as $product)
                            <tr class="{{ $loop->iteration > 5 ? 'extra-low-stock-row' : '' }}"
                                style="{{ $loop->iteration > 5 ? 'display: none;' : '' }}">
                                <td class="sku-cell">{{ $product->sku }}</td>
                                <td>
                                    <a href="{{ route('products.show', $product) }}" class="text-link">
                                        {{ $product->name }}
                                    </a>
                                </td>
                                <td class="text-right">{{ $product->reorder_level }}</td>
                                <td>
                                    @foreach ($product->warehouses as $warehouse)
                                        <span class="badge badge-low">
                                            {{ $warehouse->name }}: {{ $warehouse->pivot->quantity }} left
                                        </span>
                                    @endforeach
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-state">All products are above their reorder levels.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($lowStockProducts->count() > 5)
                <div style="margin-top: 1rem; text-align: center;">
                    <button type="button"
                            id="toggle-low-stock-btn"
                            onclick="toggleLowStockRows()"
                            style="background: #f3f4f6; border: 1px solid #d1d5db; padding: 0.45rem 1rem; border-radius: 6px; font-size: 0.85rem; font-weight: 600; color: #1b1b1b; cursor: pointer;">
                        Show all {{ $lowStockProducts->count() }} alerts
                    </button>
                </div>

                <script>
                    function toggleLowStockRows() {
                        const rows = document.querySelectorAll('.extra-low-stock-row');
                        const btn = document.getElementById('toggle-low-stock-btn');
                        const isHidden = rows[0].style.display === 'none';

                        rows.forEach(row => {
                            row.style.display = isHidden ? 'table-row' : 'none';
                        });

                        btn.textContent = isHidden
                            ? 'Show first 5 only'
                            : 'Show all {{ $lowStockProducts->count() }} alerts';
                    }
                </script>
            @endif
        </details>
    </div>

    <!-- 10 Latest stock movements -->
    <div class="card">
        <h3 class="card-title">10 Latest Stock Movements</h3>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Product</th>
                        <th>Warehouse</th>
                        <th>Type</th>
                        <th class="text-right">Qty</th>
                        <th>Recorded By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestMovements as $movement)
                        <tr>
                            <td>{{ $movement->created_at->format('d M Y, H:i') }}</td>
                            <td>
                                <a href="{{ route('products.show', $movement->product) }}" class="text-link">
                                    {{ $movement->product->name }}
                                </a>
                            </td>
                            <td>{{ $movement->warehouse->name }}</td>
                            <td><span class="badge">{{ $movement->type->value }}</span></td>
                            <td class="text-right {{ $movement->quantity > 0 ? 'qty-positive' : 'qty-negative' }}">
                                {{ $movement->quantity > 0 ? '+' . $movement->quantity : $movement->quantity }}
                            </td>
                            <td>{{ $movement->user->name }}</td>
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



    <!-- total stock value pver time Chart -->
    <div class="card">
        <h3 class="card-title">Total Stock Value (Last 7 Days)</h3>
        <canvas id="myChart" style="width:100%; max-height:320px;"></canvas>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            new Chart("myChart", {
                type: "line",
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        label: "Total Stock Value (£)",
                        backgroundColor: "rgba(27, 27, 27, 0.08)",
                        borderColor: "#1b1b1b",
                        borderWidth: 2,
                        pointBackgroundColor: "#1b1b1b",
                        cubicInterpolationMode: 'monotone',
                        data: @json($chartData)
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        yAxes: [{
                            ticks: {
                                beginAtZero: false,
                                callback: function (value) {
                                    return '£' + value.toLocaleString();
                                }
                            }
                        }]
                    }
                }
            });
        });
    </script>

</div>
@endsection
