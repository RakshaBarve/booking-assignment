<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="text-center space-y-4">
        <h1 class="text-3xl font-bold">Booking Services</h1>
        <div class="space-x-4">
            <a href="{{ route('login') }}" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Login</a>
            <a href="{{ route('register') }}" class="px-6 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">Register</a>
        </div>
    </div>
</body>
</html>
