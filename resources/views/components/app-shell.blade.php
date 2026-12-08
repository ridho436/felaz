@props([
    'title' => 'Felaz — Ruang Aman Siswa',
    'description' => 'Felaz adalah ruang aman untuk menyampaikan laporan dan berkomunikasi privat dengan MPK.',
])

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#c93a55">
    <meta name="description" content="{{ $description }}">

    <link rel="icon" type="image/png" href="{{ asset('assets/logo-mpk.png') }}">

    <title>{{ $title }}</title>

    @vite(['resources/css/app.css', 'resources/js/echo.js'])
</head>

<body {{ $attributes->merge(['class' => 'min-h-screen bg-canvas text-ink font-sans antialiased']) }}>
    <div class="flex min-h-screen flex-col">
        <main class="mx-auto w-full max-w-6xl flex-1 px-5 py-10 sm:px-8 sm:py-14">
            {{ $slot }}
        </main>
    </div>

    @stack('scripts')
</body>

</html>

