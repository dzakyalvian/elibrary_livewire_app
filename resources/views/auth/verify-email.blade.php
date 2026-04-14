<x-guest-layout>
    <div class="text-center mb-6">
        <flux:heading size="lg">Verifikasi Email</flux:heading>
        <flux:text size="sm" class="mt-1 !text-[var(--muted-foreground)]">
            Terima kasih telah mendaftar! Sebelum mulai, silakan verifikasi alamat email Anda dengan mengklik link yang baru saja kami kirimkan.
        </flux:text>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 p-3 rounded-lg bg-[var(--success)]/10 text-sm text-[var(--success)]">
            Link verifikasi baru telah dikirim ke alamat email Anda.
        </div>
    @endif

    <div class="flex flex-col gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <flux:button type="submit" variant="primary" class="w-full">
                Kirim Ulang Email Verifikasi
            </flux:button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <flux:button type="submit" variant="ghost" class="w-full">
                Keluar
            </flux:button>
        </form>
    </div>
</x-guest-layout>
