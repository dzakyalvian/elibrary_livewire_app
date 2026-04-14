<div>
    {{-- Header --}}
    <div class="mb-8">
        <flux:heading size="xl">My Library</flux:heading>
        <flux:text class="mt-1 !text-[var(--muted-foreground)]">Selamat datang kembali, {{ auth()->user()->name }}!</flux:text>
    </div>

    {{-- Stats & Quick Actions --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-8">
        {{-- Buku Dipinjam --}}
        <div class="bg-[var(--primary)] text-[var(--primary-foreground)] rounded-xl p-6 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -translate-y-8 translate-x-8"></div>
            <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full translate-y-8 -translate-x-8"></div>
            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-80">Buku Sedang Dipinjam</p>
                    <p class="text-4xl font-bold mt-2">{{ $bukuDipinjam }}</p>
                    <p class="text-sm opacity-60 mt-2">dari maksimal 5 buku</p>
                </div>
                <div class="w-14 h-14 bg-white/10 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Aksi Cepat --}}
        <div class="bg-[var(--card)] text-[var(--card-foreground)] rounded-xl border border-[var(--border)] p-6">
            <flux:heading size="lg" class="mb-4">Aksi Cepat</flux:heading>
            <div class="space-y-2">
                <a href="{{ route('books') }}" class="flex items-center p-3 rounded-lg hover:bg-[var(--secondary)] transition-colors group">
                    <div class="w-10 h-10 bg-[var(--info)]/10 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-[var(--info)]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </div>
                    <span class="ml-3 font-medium text-sm">Cari Buku</span>
                    <svg class="w-4 h-4 ml-auto text-[var(--muted-foreground)] opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
                <a href="{{ route('loans') }}" class="flex items-center p-3 rounded-lg hover:bg-[var(--secondary)] transition-colors group">
                    <div class="w-10 h-10 bg-[var(--success)]/10 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-[var(--success)]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <span class="ml-3 font-medium text-sm">Riwayat Peminjaman</span>
                    <svg class="w-4 h-4 ml-auto text-[var(--muted-foreground)] opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>
    </div>

    {{-- Riwayat Peminjaman --}}
    <div class="bg-[var(--card)] text-[var(--card-foreground)] rounded-xl border border-[var(--border)] overflow-hidden">
        <div class="px-6 py-4 border-b border-[var(--border)]">
            <flux:heading size="lg">Riwayat Peminjaman Terbaru</flux:heading>
        </div>

        @if(count($riwayatPeminjaman) > 0)
            {{-- Mobile: Card view --}}
            <div class="block sm:hidden divide-y divide-[var(--border)]">
                @foreach($riwayatPeminjaman as $pinjam)
                    <div class="p-4">
                        <div class="flex justify-between items-start">
                            <div class="min-w-0 flex-1">
                                <p class="font-medium truncate">{{ $pinjam['judul_buku'] }}</p>
                                <p class="text-sm text-[var(--muted-foreground)] mt-1">{{ $pinjam['tanggal_pinjam'] }}</p>
                            </div>
                            <flux:badge :color="$pinjam['status'] === 'dipinjam' ? 'yellow' : 'green'" size="sm" class="ml-2 flex-shrink-0">
                                {{ ucfirst($pinjam['status']) }}
                            </flux:badge>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Desktop: Table view --}}
            <div class="hidden sm:block overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-[var(--border)] bg-[var(--secondary)]/50">
                            <th class="px-6 py-3 text-left text-xs font-semibold text-[var(--muted-foreground)] uppercase tracking-wider">Judul Buku</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-[var(--muted-foreground)] uppercase tracking-wider">Tanggal Pinjam</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-[var(--muted-foreground)] uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--border)]">
                        @foreach($riwayatPeminjaman as $pinjam)
                            <tr class="hover:bg-[var(--secondary)]/30 transition-colors">
                                <td class="px-6 py-4 text-sm font-medium">{{ $pinjam['judul_buku'] }}</td>
                                <td class="px-6 py-4 text-sm text-[var(--muted-foreground)]">{{ $pinjam['tanggal_pinjam'] }}</td>
                                <td class="px-6 py-4">
                                    <flux:badge :color="$pinjam['status'] === 'dipinjam' ? 'yellow' : 'green'" size="sm">
                                        {{ ucfirst($pinjam['status']) }}
                                    </flux:badge>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-10">
                <svg class="w-12 h-12 mx-auto text-[var(--muted-foreground)]/30 mb-3" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                </svg>
                <flux:text class="!text-[var(--muted-foreground)]">Belum ada riwayat peminjaman.</flux:text>
            </div>
        @endif
    </div>
</div>
