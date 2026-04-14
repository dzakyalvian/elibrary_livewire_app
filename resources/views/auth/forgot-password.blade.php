<x-guest-layout>
    <div class="text-center mb-6">
        <flux:heading size="lg">Lupa Password</flux:heading>
        <flux:text size="sm" class="mt-1 !text-[var(--muted-foreground)]">
            Masukkan email Anda dan kami akan mengirimkan link reset password.
        </flux:text>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <flux:field>
            <flux:label>Email</flux:label>
            <flux:input
                id="email"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                placeholder="nama@email.com"
                icon="envelope"
            />
            @error('email')
                <flux:error>{{ $message }}</flux:error>
            @enderror
        </flux:field>

        <flux:button type="submit" variant="primary" class="w-full">
            Kirim Link Reset
        </flux:button>
    </form>

    <flux:separator class="my-5" />

    <p class="text-center text-sm text-[var(--muted-foreground)]">
        Ingat password?
        <a href="{{ route('login') }}" class="font-semibold text-[var(--primary)] hover:underline">Kembali ke login</a>
    </p>
</x-guest-layout>
