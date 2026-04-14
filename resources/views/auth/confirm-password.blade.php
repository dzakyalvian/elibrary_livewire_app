<x-guest-layout>
    <div class="text-center mb-6">
        <flux:heading size="lg">Konfirmasi Password</flux:heading>
        <flux:text size="sm" class="mt-1 !text-[var(--muted-foreground)]">
            Ini adalah area yang aman. Konfirmasi password Anda sebelum melanjutkan.
        </flux:text>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <flux:field>
            <flux:label>Password</flux:label>
            <flux:input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Password Anda" icon="lock-closed" />
            @error('password') <flux:error>{{ $message }}</flux:error> @enderror
        </flux:field>

        <flux:button type="submit" variant="primary" class="w-full">
            Konfirmasi
        </flux:button>
    </form>
</x-guest-layout>
