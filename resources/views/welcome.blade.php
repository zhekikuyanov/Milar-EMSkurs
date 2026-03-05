<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <div class="relative min-h-screen flex flex-col items-center justify-center">
        <h1 class="text-4xl font-bold">Laravel</h1>
        <p class="mt-4 text-gray-600">Добро пожаловать в ваш новый Laravel проект.</p>
    </div>
</body>
</html>
