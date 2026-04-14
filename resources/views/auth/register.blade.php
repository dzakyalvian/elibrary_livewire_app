<x-guest-layout>
    {{-- Header --}}
    <div class="text-center mb-6">
        <flux:heading size="lg">Buat Akun Baru</flux:heading>
        <flux:text size="sm" class="mt-1 !text-[var(--muted-foreground)]">Daftar untuk menggunakan perpustakaan</flux:text>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        {{-- Name --}}
        <flux:field>
            <flux:label>Nama Lengkap</flux:label>
            <flux:input
                id="name"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
                placeholder="Nama lengkap"
                icon="user"
            />
            @error('name')
                <flux:error>{{ $message }}</flux:error>
            @enderror
        </flux:field>

        {{-- Email --}}
        <flux:field>
            <flux:label>Email</flux:label>
            <flux:input
                id="email"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
                placeholder="nama@email.com"
                icon="envelope"
            />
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
                autocomplete="new-password"
                placeholder="Min 8 karakter"
                icon="lock-closed"
            />
            @error('password')
                <flux:error>{{ $message }}</flux:error>
            @enderror
        </flux:field>

        {{-- Confirm Password --}}
        <flux:field>
            <flux:label>Konfirmasi Password</flux:label>
            <flux:input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Ulangi password"
                icon="shield-check"
            />
            @error('password_confirmation')
                <flux:error>{{ $message }}</flux:error>
            @enderror
        </flux:field>

        {{-- Submit --}}
        <flux:button type="submit" variant="primary" class="w-full">
            Daftar
        </flux:button>
    </form>

    {{-- Divider --}}
    <flux:separator class="my-5" text="atau" />

    {{-- Login Link --}}
    <p class="text-center text-sm text-[var(--muted-foreground)]">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-[var(--primary)] hover:underline">Masuk di sini</a>
    </p>
</x-guest-layout>
