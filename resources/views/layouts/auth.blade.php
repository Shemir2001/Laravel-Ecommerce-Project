<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Auth')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite('resources/css/app.css') {{-- or your Tailwind build --}}
</head>
<body class="flex flex-col min-h-screen bg-gradient-to-b from-blue-50 to-blue-100">
    <main class="flex-grow flex items-center justify-center">
        @yield('content')
    </main>
</body>
</html>
