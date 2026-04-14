<div>
    {{-- Header Dashboard --}}
    <div class="mb-8">
        <flux:heading size="xl">Dashboard Admin</flux:heading>
        <flux:text class="mt-1 !text-[var(--muted-foreground)]">Selamat datang, {{ auth()->user()->name }}!</flux:text>
    </div>

    {{-- Statistik Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
        {{-- Total Buku --}}
        <div class="bg-[var(--card)] text-[var(--card-foreground)] rounded-xl border border-[var(--border)] p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-[var(--info)]/10 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-[var(--info)]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-sm text-[var(--muted-foreground)]">Total Buku</p>
                    <p class="text-2xl font-bold">{{ number_format($totalBuku) }}</p>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-[var(--border)]">
                <a href="{{ route('books') }}" class="text-sm font-medium text-[var(--primary)] hover:underline inline-flex items-center gap-1">
                    Lihat semua buku
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>

        {{-- Total User --}}
        <div class="bg-[var(--card)] text-[var(--card-foreground)] rounded-xl border border-[var(--border)] p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-[var(--success)]/10 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-[var(--success)]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-sm text-[var(--muted-foreground)]">Total User</p>
                    <p class="text-2xl font-bold">{{ number_format($totalUser) }}</p>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-[var(--border)]">
                <a href="{{ route('users') }}" class="text-sm font-medium text-[var(--primary)] hover:underline inline-flex items-center gap-1">
                    Kelola user
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>

        {{-- Peminjaman Aktif --}}
        <div class="bg-[var(--card)] text-[var(--card-foreground)] rounded-xl border border-[var(--border)] p-5 hover:shadow-md transition-shadow sm:col-span-2 lg:col-span-1">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-[var(--warning)]/10 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-[var(--warning)]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-sm text-[var(--muted-foreground)]">Peminjaman Aktif</p>
                    <p class="text-2xl font-bold">{{ number_format($totalPeminjamanAktif) }}</p>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-[var(--border)]">
                <a href="{{ route('loans') }}" class="text-sm font-medium text-[var(--primary)] hover:underline inline-flex items-center gap-1">
                    Lihat peminjaman
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>
    </div>

    {{-- Aktivitas Terbaru --}}
    <div class="bg-[var(--card)] text-[var(--card-foreground)] rounded-xl border border-[var(--border)] p-6">
        <flux:heading size="lg" class="mb-4">Aktivitas Terbaru</flux:heading>
        <div class="text-center py-8">
            <svg class="w-12 h-12 mx-auto text-[var(--muted-foreground)]/30 mb-3" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            <flux:text class="!text-[var(--muted-foreground)]">Aktivitas terbaru akan ditampilkan di sini.</flux:text>
        </div>
    </div>
</div>
