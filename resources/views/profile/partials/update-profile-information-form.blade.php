<section>
    <header>
        <flux:heading size="lg">Informasi Profil</flux:heading>
        <flux:text class="mt-1 !text-[var(--muted-foreground)]">
            Perbarui informasi profil dan alamat email akun Anda.
        </flux:text>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <flux:field>
            <flux:label>Nama</flux:label>
            <flux:input id="name" name="name" type="text" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            @error('name') <flux:error>{{ $message }}</flux:error> @enderror
        </flux:field>

        <flux:field>
            <flux:label>Email</flux:label>
            <flux:input id="email" name="email" type="email" :value="old('email', $user->email)" required autocomplete="username" />
            @error('email') <flux:error>{{ $message }}</flux:error> @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-sm text-[var(--warning)]">
                        Email Anda belum terverifikasi.
                        <button form="send-verification" class="underline text-sm text-[var(--primary)] hover:opacity-80">
                            Klik untuk kirim ulang email verifikasi.
                        </button>
                    </p>
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-[var(--success)]">
                            Link verifikasi baru telah dikirim ke email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </flux:field>

        <div class="flex items-center gap-4">
            <flux:button type="submit" variant="primary">Simpan</flux:button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                   class="text-sm text-[var(--success)]">
                    Tersimpan.
                </p>
            @endif
        </div>
    </form>
</section>
