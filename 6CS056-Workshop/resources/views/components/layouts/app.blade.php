@props(['title' => 'Home', 'narrow' => false])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{ $title }} | Training Institute</title>
</head>
<body class="min-h-screen flex flex-col bg-[#F7F7F8] text-zinc-900 antialiased selection:bg-orange-100 selection:text-orange-900">
    <x-navbar />

    <main class="flex-1 w-full">
        <div class="mx-auto w-full {{ $narrow ? 'max-w-3xl' : 'max-w-6xl' }} px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
            {{ $slot }}
        </div>
    </main>

    <x-footer />
</body>
</html>
