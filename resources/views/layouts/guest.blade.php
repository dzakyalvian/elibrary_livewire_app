<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="E-Library — Sistem Manajemen Perpustakaan Digital">
    <title>{{ config('app.name', 'E-Library') }}</title>

    {{-- Fonts: Roboto --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=roboto:300,400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[var(--background)] text-[var(--foreground)] antialiased">

    {{-- Theme toggle --}}
    <div class="fixed top-4 right-4 z-50">
    </div>

    {{-- Main Container --}}
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-sm">

            {{-- Logo & Title --}}
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-[var(--primary)] text-[var(--primary-foreground)] mb-4 shadow-md">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                    </svg>
                </div>
                <h1 class="text-xl font-bold text-[var(--foreground)]">E-Library</h1>
                <p class="text-sm text-[var(--muted-foreground)] mt-1">Sistem Manajemen Perpustakaan</p>
            </div>

            {{-- Form Card --}}
            <div class="bg-[var(--card)] text-[var(--card-foreground)] rounded-xl border border-[var(--border)] shadow-sm p-6">
                {{ $slot }}
            </div>

            {{-- Footer --}}
            <p class="mt-6 text-center text-xs text-[var(--muted-foreground)]">
                &copy; {{ date('Y') }} E-Library. All rights reserved.
            </p>
        </div>
    </div>

    @fluxScripts
</body>

</html>