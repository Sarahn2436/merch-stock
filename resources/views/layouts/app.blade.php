<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>"Merch Stock"</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: "Lato", sans-serif;
        }
        .nav {
            background-color: #333;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .nav-links {
            display: flex;
        }
        .nav a {
            color: #f2f2f2;
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
            font-size: 17px;
        }
        .nav a:hover,
        .nav a.active {
            background-color: #ddd;
            color: black;
        }
        .logout-btn {
            background: #ddd;
            color: black;
            border: none;
            padding: 6px 12px;
            margin-right: 16px;
            font-size: 14px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            font-family: inherit;
            transition: background 0.2s ease;
        }
        .logout-btn:hover {
            background: #ccc;
        }
    </style>
</head>
<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b1b] dark:text-[#EDEDEC] flex flex-col min-h-screen">

    <!-- Navigation -->

    <header class="w-full text-sm mb-6">
        <nav class="nav">
            <div class="nav-links">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">Products</a>
                <a href="{{ route('suppliers.index') }}" class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}">Suppliers</a>
                <a href="{{ route('warehouse.index') }}" class="{{ request()->routeIs('warehouse.*') ? 'active' : '' }}">Warehouse</a>
                <a href="{{ route('reports.reorder') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">Reports</a>
            </div>

            <!-- Logout Button -->
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="logout-btn">Log out</button>
            </form>
        </nav>
    </header>

    <!-- main content-->
    <main class="flex-grow w-full px-6">
        @yield('content')
    </main>


    </body>
    </html>
