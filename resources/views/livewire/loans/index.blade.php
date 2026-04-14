<div>
    {{-- Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <flux:heading size="xl">Peminjaman Buku</flux:heading>
            <flux:text class="mt-1 !text-[var(--muted-foreground)]">Kelola peminjaman buku perpustakaan</flux:text>
        </div>
        <flux:button wire:click="openModal" variant="primary" icon="plus">
            Peminjaman Baru
        </flux:button>
    </div>

    {{-- Flash Messages --}}
    @if (session()->has('message'))
        <div class="mb-4 flex items-center gap-3 p-4 bg-[var(--success)]/10 border border-[var(--success)]/20 rounded-xl">
            <svg class="w-5 h-5 text-[var(--success)] flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            <span class="text-sm font-medium text-[var(--success)]">{{ session('message') }}</span>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="mb-4 flex items-center gap-3 p-4 bg-[var(--destructive)]/10 border border-[var(--destructive)]/20 rounded-xl">
            <svg class="w-5 h-5 text-[var(--destructive)] flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
            </svg>
            <span class="text-sm font-medium text-[var(--destructive)]">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Search & Filter --}}
    <div class="bg-[var(--card)] rounded-xl border border-[var(--border)] p-4 mb-6">
        <div class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <flux:input
                    wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama peminjam atau judul buku..."
                    icon="magnifying-glass"
                />
            </div>
            <div class="sm:w-48">
                <flux:select wire:model.live="status">
                    <flux:select.option value="">Semua Status</flux:select.option>
                    <flux:select.option value="dipinjam">Dipinjam</flux:select.option>
                    <flux:select.option value="dikembalikan">Dikembalikan</flux:select.option>
                    <flux:select.option value="terlambat">Terlambat</flux:select.option>
                </flux:select>
            </div>
        </div>
    </div>

    {{-- Loans List --}}
    <div class="bg-[var(--card)] rounded-xl border border-[var(--border)] overflow-hidden">
        {{-- Mobile View --}}
        <div class="block sm:hidden divide-y divide-[var(--border)]">
            @forelse($loans as $loan)
                <div class="p-4">
                    <div class="flex justify-between items-start">
                        <div class="min-w-0 flex-1">
                            <p class="font-medium text-sm">{{ $loan->book->judul ?? '-' }}</p>
                            <p class="text-xs text-[var(--muted-foreground)] mt-0.5">Peminjam: {{ $loan->user->name ?? '-' }}</p>
                            <p class="text-xs text-[var(--muted-foreground)] mt-1">
                                {{ $loan->tanggal_pinjam->format('d M Y') }} — {{ $loan->tanggal_kembali->format('d M Y') }}
                            </p>
                        </div>
                        <flux:badge
                            :color="$loan->status === 'dipinjam' ? 'yellow' : ($loan->status === 'dikembalikan' ? 'green' : 'red')"
                            size="sm"
                            class="ml-2 flex-shrink-0"
                        >
                            {{ ucfirst($loan->status) }}
                        </flux:badge>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center">
                    <flux:text class="!text-[var(--muted-foreground)]">Belum ada data peminjaman.</flux:text>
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
                        <th class="px-6 py-3 text-left text-xs font-semibold text-[var(--muted-foreground)] uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border)]">
                    @forelse($loans as $loan)
                        <tr class="hover:bg-[var(--secondary)]/30 transition-colors">
                            <td class="px-6 py-4 text-sm">{{ $loan->user->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-[var(--muted-foreground)]">{{ $loan->book->judul ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-[var(--muted-foreground)]">{{ $loan->tanggal_pinjam->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-sm text-[var(--muted-foreground)]">{{ $loan->tanggal_kembali->format('d M Y') }}</td>
                            <td class="px-6 py-4">
                                <flux:badge
                                    :color="$loan->status === 'dipinjam' ? 'yellow' : ($loan->status === 'dikembalikan' ? 'green' : 'red')"
                                    size="sm"
                                >
                                    {{ ucfirst($loan->status) }}
                                </flux:badge>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center">
                                <flux:text class="!text-[var(--muted-foreground)]">Belum ada data peminjaman.</flux:text>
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

    {{-- Modal Form Peminjaman --}}
    @if($showModal)
    <flux:modal wire:model="showModal" class="max-w-md">
        <form wire:submit="save" class="space-y-1">
            <flux:heading size="lg">Peminjaman Baru</flux:heading>
            <flux:text class="!text-[var(--muted-foreground)]">Isi detail peminjaman buku</flux:text>

            <div class="space-y-4 mt-4">
                <flux:field>
                    <flux:label>Peminjam <span class="text-[var(--destructive)]">*</span></flux:label>
                    <flux:select wire:model="userId">
                        <flux:select.option value="">Pilih Peminjam</flux:select.option>
                        @foreach($users as $user)
                            <flux:select.option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</flux:select.option>
                        @endforeach
                    </flux:select>
                    @error('userId') <flux:error>{{ $message }}</flux:error> @enderror
                </flux:field>

                <flux:field>
                    <flux:label>Buku <span class="text-[var(--destructive)]">*</span></flux:label>
                    <flux:select wire:model="bookId">
                        <flux:select.option value="">Pilih Buku</flux:select.option>
                        @foreach($books as $book)
                            <flux:select.option value="{{ $book->id }}">{{ $book->judul }} (Stok: {{ $book->stok }})</flux:select.option>
                        @endforeach
                    </flux:select>
                    @error('bookId') <flux:error>{{ $message }}</flux:error> @enderror
                </flux:field>

                <div class="grid grid-cols-2 gap-4">
                    <flux:field>
                        <flux:label>Tanggal Pinjam <span class="text-[var(--destructive)]">*</span></flux:label>
                        <flux:input type="date" wire:model="tanggalPinjam" />
                        @error('tanggalPinjam') <flux:error>{{ $message }}</flux:error> @enderror
                    </flux:field>
                    <flux:field>
                        <flux:label>Batas Kembali <span class="text-[var(--destructive)]">*</span></flux:label>
                        <flux:input type="date" wire:model="tanggalKembali" />
                        @error('tanggalKembali') <flux:error>{{ $message }}</flux:error> @enderror
                    </flux:field>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <flux:button type="button" wire:click="closeModal" variant="ghost">Batal</flux:button>
                <flux:button type="submit" variant="primary">Simpan Peminjaman</flux:button>
            </div>
        </form>
    </flux:modal>
    @endif
</div>
