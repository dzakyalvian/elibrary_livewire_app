<div>
    <div class="mb-8">
        <flux:heading size="xl">{{ $title ?? 'Halaman' }}</flux:heading>
    </div>

    <div class="bg-[var(--card)] text-[var(--card-foreground)] rounded-xl border border-[var(--border)] p-8 text-center">
        <svg class="w-16 h-16 mx-auto text-[var(--muted-foreground)]/20 mb-4" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17l-5.384-3.19A1.5 1.5 0 015 10.655V5.5A1.5 1.5 0 016.5 4h11A1.5 1.5 0 0119 5.5v5.155c0 .539-.29 1.036-.756 1.3l-5.384 3.19a1.5 1.5 0 01-1.44.025z" />
        </svg>
        <flux:heading size="lg">{{ $message ?? 'Coming Soon' }}</flux:heading>
        <flux:text class="mt-2 !text-[var(--muted-foreground)]">Halaman ini sedang dalam pengembangan.</flux:text>
    </div>
</div>
