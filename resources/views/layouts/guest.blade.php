<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'E-Library') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=roboto:300,400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    {{-- Variabel CSS agar var(--primary) dkk berfungsi --}}
    <style>
        :root {
            --background: #ffffff;
            --foreground: #09090b;
            --primary: #18181b;
            --primary-foreground: #fafafa;
            --muted-foreground: #71717a;
            --card: #ffffff;
            --card-foreground: #09090b;
            --border: #e4e4e7;
        }

        .dark {
            --background: #09090b;
            --foreground: #fafafa;
            --primary: #fafafa;
            --primary-foreground: #18181b;
            --muted-foreground: #a1a1aa;
            --card: #09090b;
            --card-foreground: #fafafa;
            --border: #27272a;
        }
    </style>
</head>

<body class="min-h-screen bg-[var(--background)] text-[var(--foreground)]">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-sm">

            {{-- Form Card --}}
            <div class="bg-[var(--card)] rounded-xl border border-[var(--border)] shadow-sm p-6">
                {{ $slot }}
            </div>

            <p class="mt-6 text-center text-xs text-[var(--muted-foreground)]">
                &copy; {{ date('Y') }} E-Library. All rights reserved.
            </p>
        </div>
    </div>
    @fluxScripts
</body>

</html>