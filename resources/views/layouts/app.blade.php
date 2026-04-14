<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'E-Library') }}</title>

    {{-- Dark Mode Script --}}
    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    {{-- Fonts: Roboto --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=roboto:300,400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="min-h-screen bg-[var(--background)] text-[var(--foreground)] antialiased lg:grid lg:grid-cols-[auto_1fr]">

    <flux:sidebar sticky stashable class="border-r border-[var(--border)] bg-[var(--card)] dark:bg-[var(--card)]">
        <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

        {{-- Logo --}}
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-2 mb-2">
            <div class="flex items-center justify-center w-9 h-9 rounded-lg bg-[var(--primary)] text-[var(--primary-foreground)]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                </svg>
            </div>
            <div>
                <flux:heading size="sm" class="!font-bold">E-Library</flux:heading>
                <flux:text size="xs" class="!text-[var(--muted-foreground)]">Sistem Perpustakaan</flux:text>
            </div>
        </a>

        <flux:separator class="my-2" />

        {{-- Navigation --}}
        <flux:navlist>
            <flux:navlist.group heading="Menu Utama">
                <flux:navlist.item icon="home" href="{{ route('dashboard') }}" :current="request()->routeIs('dashboard')">
                    Dashboard
                </flux:navlist.item>
                <flux:navlist.item icon="book-open" href="{{ route('books') }}" :current="request()->routeIs('books')">
                    Data Buku
                </flux:navlist.item>
                <flux:navlist.item icon="arrow-right-start-on-rectangle" href="{{ route('loans') }}" :current="request()->routeIs('loans')">
                    Peminjaman
                </flux:navlist.item>
                <flux:navlist.item icon="arrow-uturn-left" href="{{ route('returns') }}" :current="request()->routeIs('returns')">
                    Pengembalian
                </flux:navlist.item>
            </flux:navlist.group>

            @if(auth()->check() && auth()->user()->role === 'admin')
            <flux:navlist.group heading="Administrator">
                <flux:navlist.item icon="users" href="{{ route('users') }}" :current="request()->routeIs('users')">
                    Kelola User
                </flux:navlist.item>
            </flux:navlist.group>
            @endif
        </flux:navlist>

        <flux:spacer />

        {{-- Theme Toggle --}}
        <div class="px-2 mb-2" x-data="{
            theme: localStorage.getItem('color-theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'),
            toggleTheme() {
                this.theme = this.theme === 'dark' ? 'light' : 'dark';
                localStorage.setItem('color-theme', this.theme);
                if (this.theme === 'dark') {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            }
        }">
            <button @click="toggleTheme()" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors hover:bg-[var(--accent)] hover:text-[var(--foreground)] text-[var(--muted-foreground)]">
                <svg x-show="theme !== 'dark'" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                </svg>
                <svg x-show="theme === 'dark'" x-cloak style="display: none;" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                </svg>
                <span x-text="theme === 'dark' ? 'Light Mode' : 'Dark Mode'"></span>
            </button>
        </div>

            <flux:separator class="my-2" />

            {{-- User Profile Footer --}}
            <div class="px-2 py-2">
                <flux:dropdown position="top" align="start">
                    <flux:profile
                        :name="auth()->user()->name ?? 'Guest'"
                        :initials="strtoupper(substr(auth()->user()->name ?? 'G', 0, 1))"
                        icon-trailing="chevron-up-down" />
                    <flux:menu class="min-w-[200px]">
                        <flux:menu.item icon="user-circle" href="{{ route('profile.edit') }}">
                            Profil Saya
                        </flux:menu.item>
                        <flux:separator />
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <flux:menu.item icon="arrow-right-start-on-rectangle" type="submit">
                                Keluar
                            </flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            </div>
    </flux:sidebar>

    {{-- Header (Mobile) --}}
    <flux:header class="lg:hidden border-b border-[var(--border)] bg-[var(--card)]">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

        <flux:spacer />


        <flux:dropdown position="bottom" align="end">
            <flux:profile
                :initials="strtoupper(substr(auth()->user()->name ?? 'G', 0, 1))"
                icon-trailing="chevron-down" />
            <flux:menu>
                <flux:menu.item icon="user-circle" href="{{ route('profile.edit') }}">
                    Profil Saya
                </flux:menu.item>
                <flux:separator />
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <flux:menu.item icon="arrow-right-start-on-rectangle" type="submit">
                        Keluar
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:header>

    {{-- Main Content --}}
    <flux:main class="bg-[var(--background)]">
        {{ $slot }}

        {{-- Footer --}}
        <div class="mt-8 pt-4 border-t border-[var(--border)]">
            <p class="text-center text-xs text-[var(--muted-foreground)]">
                &copy; {{ date('Y') }} E-Library. Built with Laravel + Livewire + Flux UI.
            </p>
        </div>
    </flux:main>

    {{-- Toast Notifications --}}
    <flux:toast position="top-right" />

    @livewireScripts
    @fluxScripts
</body>

</html>