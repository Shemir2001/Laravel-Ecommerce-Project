<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Store')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite('resources/css/app.css')
</head>
<body class="flex flex-col min-h-screen bg-gray-50">
    {{-- Navbar --}}
    @include('shared.navbar')

    <main class="flex-grow pt-16">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('shared.footer')

    {{-- Cart sidebar only for logged-in users --}}
    @auth
        @include('shared.cart-sidebar')
    @endauth

    @include('components.accessibility-reader')
    @vite('resources/js/app.js')
</body>
</html>
