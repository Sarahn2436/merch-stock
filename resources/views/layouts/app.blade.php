<!DOCTYPE html>
<!-- layout for navigation and overall page -->
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __("Merch Stock") }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,300;0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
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

        .nav a:hover {
            background-color: #ddd;
            color: black;
        }

        .nav a.active {
            background-color: #ddd;
            color: black;
        }

        body {
            font-family: "Lato", sans-serif;
        }
    </style>
</head>

<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b1b] flex flex-col min-h-screen">
    <!-- Header/navigation -->
    <header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6 mx-auto">
        <nav class="nav">
            <div class="nav-links">
                <a href="#" class="active">{{ __("Dashboard") }}</a>
                <a href="#" class="active">{{ __("Products") }}</a>
                <a href="#" class="active">{{ __("Suppliers") }}</a>
            </div>

            <form action="#" method="GET" style="margin: 0; padding-right: 16px;">
                @csrf
                <button type="submit"
                    style="background: #ddd; color: black; border: none; padding: 6px 12px; font-size: 14px; border-radius: 4px; cursor: pointer; font-weight: bold; font-family: inherit;">
                    {{ __("Logout") }}
                </button>
            </form>
        </nav>
    </header>

    <!-- main content -->
    <main class="flex-grow w-full lg:max-w-4xl max-w-[335px] mx-auto px-6">
        @yield('content')
    </main>
</body>

</html>