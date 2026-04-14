<section>
    <header>
        <flux:heading size="lg">Ubah Password</flux:heading>
        <flux:text class="mt-1 !text-[var(--muted-foreground)]">
            Pastikan akun Anda menggunakan password yang panjang dan acak agar tetap aman.
        </flux:text>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('put')

        <flux:field>
            <flux:label>Password Saat Ini</flux:label>
            <flux:input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" />
            @if($errors->updatePassword->has('current_password'))
                <flux:error>{{ $errors->updatePassword->first('current_password') }}</flux:error>
            @endif
        </flux:field>

        <flux:field>
            <flux:label>Password Baru</flux:label>
            <flux:input id="update_password_password" name="password" type="password" autocomplete="new-password" />
            @if($errors->updatePassword->has('password'))
                <flux:error>{{ $errors->updatePassword->first('password') }}</flux:error>
            @endif
        </flux:field>

        <flux:field>
            <flux:label>Konfirmasi Password</flux:label>
            <flux:input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" />
            @if($errors->updatePassword->has('password_confirmation'))
                <flux:error>{{ $errors->updatePassword->first('password_confirmation') }}</flux:error>
            @endif
        </flux:field>

        <div class="flex items-center gap-4">
            <flux:button type="submit" variant="primary">Simpan</flux:button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                   class="text-sm text-[var(--success)]">
                    Tersimpan.
                </p>
            @endif
        </div>
    </form>
</section>
