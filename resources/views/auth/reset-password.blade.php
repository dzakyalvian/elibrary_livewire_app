<x-guest-layout>
    <div class="text-center mb-6">
        <flux:heading size="lg">Reset Password</flux:heading>
        <flux:text size="sm" class="mt-1 !text-[var(--muted-foreground)]">Masukkan password baru Anda</flux:text>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <flux:field>
            <flux:label>Email</flux:label>
            <flux:input id="email" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" icon="envelope" />
            @error('email') <flux:error>{{ $message }}</flux:error> @enderror
        </flux:field>

        <flux:field>
            <flux:label>Password Baru</flux:label>
            <flux:input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Min 8 karakter" icon="lock-closed" />
            @error('password') <flux:error>{{ $message }}</flux:error> @enderror
        </flux:field>

        <flux:field>
            <flux:label>Konfirmasi Password</flux:label>
            <flux:input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password" icon="shield-check" />
            @error('password_confirmation') <flux:error>{{ $message }}</flux:error> @enderror
        </flux:field>

        <flux:button type="submit" variant="primary" class="w-full">
            Reset Password
        </flux:button>
    </form>
</x-guest-layout>
