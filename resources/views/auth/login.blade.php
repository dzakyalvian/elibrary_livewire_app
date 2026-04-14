<x-guest-layout>
    {{-- Header --}}
    <div class="text-center mb-6">
        <flux:heading size="lg">Selamat Datang!</flux:heading>
        <flux:text size="sm" class="mt-1 !text-[var(--muted-foreground)]">Masuk ke akun Anda</flux:text>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        {{-- Email --}}
        <flux:field>
            <flux:label>Email</flux:label>
            <flux:input
                id="email"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="nama@email.com"
                icon="envelope" />
            @error('email')
            <flux:error>{{ $message }}</flux:error>
            @enderror
        </flux:field>

        {{-- Password --}}
        <flux:field>
            <flux:label>Password</flux:label>
            <flux:input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="••••••••"
                icon="lock-closed" />
            @error('password')
            <flux:error>{{ $message }}</flux:error>
            @enderror
        </flux:field>

        {{-- Remember & Forgot --}}
        <div class="flex items-center justify-between">
            <flux:checkbox id="remember_me" name="remember" label="Ingat saya" />

            @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="text-sm font-medium text-[var(--primary)] hover:underline">
                Lupa password?
            </a>
            @endif
        </div>

        {{-- Submit --}}
        <flux:button type="submit" variant="primary" class="w-full">
            Masuk
        </flux:button>
    </form>

    {{-- Divider --}}
    <flux:separator class="my-5" text="atau" />

    {{-- Register Link --}}
    <p class="text-center text-sm text-[var(--muted-foreground)]">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-[var(--primary)] hover:underline">Daftar sekarang</a>
    </p>
</x-guest-layout>