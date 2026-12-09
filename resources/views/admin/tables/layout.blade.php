<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Warkop Sumringah</title>
    <x-brand.favicon />
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-stone-100 text-stone-900 print:bg-white">
    <header class="bg-[#9b0f1a] text-white print:hidden">
        <nav class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-2 px-4 py-4 sm:px-6">
            <a href="{{ route(auth()->user()->role.'.mejas.index') }}" class="text-sm font-semibold underline underline-offset-4">Kembali ke Info Meja</a>
            <span class="flex items-center gap-2 text-sm font-bold">
                <x-brand.logo alt="" width="28" height="28" class="size-7 rounded-full object-cover" />
                Warkop Sumringah
            </span>
        </nav>
    </header>
    <main class="mx-auto max-w-5xl px-4 py-6 sm:px-6">
        @if (session('success'))
            <p role="status" class="mb-4 rounded-md border border-green-200 bg-green-50 p-3 text-sm text-green-900 print:hidden">{{ session('success') }}</p>
        @endif
        @yield('content')
    </main>
</body>
</html>
