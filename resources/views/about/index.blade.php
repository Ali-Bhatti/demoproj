{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Page</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-900 text-white">
    <div class="flex flex-col items-center justify-center min-h-screen">
        <h1 class="text-3xl bg-blue-300 rounded-xl p-4">Welcome to the About Page</h1>
        <h2 class="text-2xl mt-4">Hello, {{ $name }}!</h2>
    </div>
</body>
</html> --}}

<x-layout>
    <h1 class="text-3xl bg-blue-300 rounded-xl p-4">Welcome to the About Page</h1>
    <h2 class="text-2xl mt-4">Hello, {{ $name }}!</h2>
</x-layout>