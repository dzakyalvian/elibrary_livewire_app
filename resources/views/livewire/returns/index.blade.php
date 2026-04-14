<div>
    {{-- Header --}}
    <div class="mb-6">
        <flux:heading size="xl">Pengembalian Buku</flux:heading>
        <flux:text class="mt-1 !text-[var(--muted-foreground)]">Proses pengembalian buku yang sedang dipinjam</flux:text>
    </div>

    {{-- Flash Message --}}
    @if (session()->has('message'))
        <div class="mb-4 flex items-center gap-3 p-4 bg-[var(--success)]/10 border border-[var(--success)]/20 rounded-xl">
            <svg class="w-5 h-5 text-[var(--success)] flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            <span class="text-sm font-medium text-[var(--success)]">{{ session('message') }}</span>
        </div>
    @endif

    {{-- Search --}}
    <div class="bg-[var(--card)] rounded-xl border border-[var(--border)] p-4 mb-6">
        <flux:input
            wire:model.live.debounce.300ms="search"
            placeholder="Cari nama peminjam atau judul buku..."
            icon="magnifying-glass"
        />
    </div>

    {{-- Loans to Return --}}
    <div class="bg-[var(--card)] rounded-xl border border-[var(--border)] overflow-hidden">
        <div class="px-5 py-3 bg-[var(--warning)]/10 border-b border-[var(--warning)]/20">
            <p class="text-sm font-medium text-[var(--warning)]">
                📚 Daftar buku yang sedang dipinjam dan perlu dikembalikan
            </p>
        </div>

        {{-- Mobile View --}}
        <div class="block sm:hidden divide-y divide-[var(--border)]">
            @forelse($loans as $loan)
                <div class="p-4">
                    <div class="flex justify-between items-start">
                        <div class="min-w-0 flex-1">
                            <p class="font-medium text-sm">{{ $loan->book->judul ?? '-' }}</p>
                            <p class="text-xs text-[var(--muted-foreground)]">Peminjam: {{ $loan->user->name ?? '-' }}</p>
                            <p class="text-xs mt-1 {{ $loan->tanggal_kembali < now() ? 'text-[var(--destructive)] font-medium' : 'text-[var(--muted-foreground)]' }}">
                                Batas: {{ $loan->tanggal_kembali->format('d M Y') }}
                                @if($loan->tanggal_kembali < now())
                                    <flux:badge color="red" size="sm" class="ml-1">TERLAMBAT</flux:badge>
                                @endif
                            </p>
                        </div>
                        <flux:button wire:click="confirmReturn({{ $loan->id }})" size="xs" variant="primary" class="ml-2 flex-shrink-0">
                            Kembalikan
                        </flux:button>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center">
                    <svg class="w-12 h-12 mx-auto text-[var(--muted-foreground)]/20 mb-3" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <flux:text class="!text-[var(--muted-foreground)]">Tidak ada buku yang perlu dikembalikan.</flux:text>
                </div>
            @endforelse
        </div>

        {{-- Desktop View --}}
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-[var(--secondary)]/50 border-b border-[var(--border)]">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-[var(--muted-foreground)] uppercase tracking-wider">Peminjam</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-[var(--muted-foreground)] uppercase tracking-wider">Buku</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-[var(--muted-foreground)] uppercase tracking-wider">Tgl Pinjam</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-[var(--muted-foreground)] uppercase tracking-wider">Batas Kembali</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-[var(--muted-foreground)] uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border)]">
                    @forelse($loans as $loan)
                        <tr class="hover:bg-[var(--secondary)]/30 transition-colors {{ $loan->tanggal_kembali < now() ? 'bg-[var(--destructive)]/5' : '' }}">
                            <td class="px-6 py-4 text-sm">{{ $loan->user->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-[var(--muted-foreground)]">{{ $loan->book->judul ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-[var(--muted-foreground)]">{{ $loan->tanggal_pinjam->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="{{ $loan->tanggal_kembali < now() ? 'text-[var(--destructive)] font-medium' : 'text-[var(--muted-foreground)]' }}">
                                    {{ $loan->tanggal_kembali->format('d M Y') }}
                                </span>
                                @if($loan->tanggal_kembali < now())
                                    <flux:badge color="red" size="sm" class="ml-2">TERLAMBAT</flux:badge>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <flux:button wire:click="confirmReturn({{ $loan->id }})" size="xs" variant="primary">
                                    Kembalikan
                                </flux:button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center">
                                <flux:text class="!text-[var(--muted-foreground)]">Tidak ada buku yang perlu dikembalikan.</flux:text>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-[var(--border)]">
            {{ $loans->links() }}
        </div>
    </div>

    {{-- Modal Konfirmasi Pengembalian --}}
    @if($showModal && $selectedLoan)
    <flux:modal wire:model="showModal" class="max-w-sm">
        <div class="text-center">
            <div class="w-14 h-14 bg-[var(--success)]/10 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-[var(--success)]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <flux:heading size="lg">Konfirmasi Pengembalian</flux:heading>

            <div class="bg-[var(--secondary)] rounded-lg p-3 my-4 text-left text-sm space-y-1">
                <p><strong>Buku:</strong> {{ $selectedLoan->book->judul ?? '-' }}</p>
                <p><strong>Peminjam:</strong> {{ $selectedLoan->user->name ?? '-' }}</p>
                <p><strong>Tgl Pinjam:</strong> {{ $selectedLoan->tanggal_pinjam->format('d M Y') }}</p>
            </div>

            <flux:text class="!text-[var(--muted-foreground)]">Apakah buku ini sudah dikembalikan?</flux:text>

            <div class="flex gap-3 mt-6">
                <flux:button wire:click="closeModal" variant="ghost" class="flex-1">Batal</flux:button>
                <flux:button wire:click="processReturn" variant="primary" class="flex-1">Ya, Sudah Dikembalikan</flux:button>
            </div>
        </div>
    </flux:modal>
    @endif
</div>
