<div>
    {{-- Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <flux:heading size="xl">Data Buku</flux:heading>
            <flux:text class="mt-1 !text-[var(--muted-foreground)]">Kelola koleksi buku perpustakaan Anda</flux:text>
        </div>

        @if(auth()->check() && auth()->user()->role === 'admin')
        <flux:button wire:click="openModal" variant="primary" icon="plus">
            Tambah Buku
        </flux:button>
        @endif
    </div>

    {{-- Flash Message --}}
    @if (session()->has('message'))
    <div class="mb-6 flex items-center gap-3 p-4 bg-[var(--success)]/10 border border-[var(--success)]/20 rounded-xl">
        <svg class="w-5 h-5 text-[var(--success)] flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
        </svg>
        <span class="text-sm font-medium text-[var(--success)]">{{ session('message') }}</span>
    </div>
    @endif

    {{-- Statistics Cards --}}
    <div class="mb-6 grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-[var(--card)] rounded-xl border border-[var(--border)] p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-4">
                <div class="flex-shrink-0 w-11 h-11 bg-[var(--info)]/10 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-[var(--info)]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                    </svg>
                </div>
                <div>
                    <p class="text-xl font-bold">{{ $books->total() }}</p>
                    <p class="text-xs text-[var(--muted-foreground)]">Total Buku</p>
                </div>
            </div>
        </div>

        <div class="bg-[var(--card)] rounded-xl border border-[var(--border)] p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-4">
                <div class="flex-shrink-0 w-11 h-11 bg-[var(--success)]/10 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-[var(--success)]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xl font-bold text-[var(--success)]">{{ $books->where('stok', '>', 0)->count() }}</p>
                    <p class="text-xs text-[var(--muted-foreground)]">Tersedia</p>
                </div>
            </div>
        </div>

        <div class="bg-[var(--card)] rounded-xl border border-[var(--border)] p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-4">
                <div class="flex-shrink-0 w-11 h-11 bg-[var(--destructive)]/10 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-[var(--destructive)]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xl font-bold text-[var(--destructive)]">{{ $books->where('stok', 0)->count() }}</p>
                    <p class="text-xs text-[var(--muted-foreground)]">Habis</p>
                </div>
            </div>
        </div>

        <div class="bg-[var(--card)] rounded-xl border border-[var(--border)] p-5 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-4">
                <div class="flex-shrink-0 w-11 h-11 bg-[var(--primary)]/10 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-[var(--primary)]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xl font-bold text-[var(--primary)]">{{ $kategoris->count() }}</p>
                    <p class="text-xs text-[var(--muted-foreground)]">Kategori</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Search & Filter --}}
    <div class="mb-6 bg-[var(--card)] rounded-xl border border-[var(--border)] p-4">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <flux:input
                    wire:model.live.debounce.300ms="search"
                    placeholder="Cari judul buku atau penulis..."
                    icon="magnifying-glass"
                />
            </div>
            <div class="w-full md:w-56">
                <flux:select wire:model.live="kategori">
                    <flux:select.option value="">Semua Kategori</flux:select.option>
                    @foreach($kategoris as $kat)
                        <flux:select.option value="{{ $kat }}">{{ $kat }}</flux:select.option>
                    @endforeach
                </flux:select>
            </div>
        </div>
    </div>

    {{-- Data Table --}}
    <div class="bg-[var(--card)] rounded-xl border border-[var(--border)] overflow-hidden">
        {{-- Mobile View --}}
        <div class="sm:hidden divide-y divide-[var(--border)]">
            @forelse($books as $book)
            <div class="p-4 hover:bg-[var(--secondary)]/30 transition-colors">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            @if($book->kategori)
                            <flux:badge color="indigo" size="sm">{{ $book->kategori }}</flux:badge>
                            @endif
                            <flux:badge :color="$book->stok > 0 ? 'green' : 'red'" size="sm">
                                Stok: {{ $book->stok }}
                            </flux:badge>
                        </div>
                        <h3 class="text-sm font-semibold truncate">{{ $book->judul }}</h3>
                        <p class="text-sm text-[var(--muted-foreground)]">{{ $book->penulis }}</p>
                        @if($book->penerbit)
                        <p class="text-xs text-[var(--muted-foreground)]/60 mt-1">{{ $book->penerbit }}</p>
                        @endif
                    </div>
                    @if(auth()->check() && auth()->user()->role === 'admin')
                    <div class="flex flex-col gap-1">
                        <flux:button wire:click="editBook({{ $book->id }})" size="xs" variant="ghost" icon="pencil-square" />
                        <flux:button wire:click="confirmDelete({{ $book->id }})" size="xs" variant="ghost" icon="trash" class="!text-[var(--destructive)]" />
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="p-12 text-center">
                <svg class="w-14 h-14 text-[var(--muted-foreground)]/20 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                </svg>
                <flux:heading size="sm">Belum ada data buku</flux:heading>
                <flux:text size="sm" class="mt-1 !text-[var(--muted-foreground)]">Mulai dengan menambahkan buku pertama</flux:text>
            </div>
            @endforelse
        </div>

        {{-- Desktop View --}}
        <div class="hidden sm:block">
            <table class="w-full">
                <thead>
                    <tr class="bg-[var(--secondary)]/50 border-b border-[var(--border)]">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-[var(--muted-foreground)] uppercase tracking-wider">Buku</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-[var(--muted-foreground)] uppercase tracking-wider">Penerbit</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-[var(--muted-foreground)] uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-[var(--muted-foreground)] uppercase tracking-wider">Stok</th>
                        @if(auth()->check() && auth()->user()->role === 'admin')
                        <th class="px-6 py-3 text-right text-xs font-semibold text-[var(--muted-foreground)] uppercase tracking-wider">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border)]">
                    @forelse($books as $book)
                    <tr class="hover:bg-[var(--secondary)]/30 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex-shrink-0 w-9 h-9 bg-[var(--primary)] rounded-lg flex items-center justify-center">
                                    <span class="text-[var(--primary-foreground)] font-bold text-xs">{{ strtoupper(substr($book->judul, 0, 1)) }}</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold truncate">{{ $book->judul }}</p>
                                    <p class="text-xs text-[var(--muted-foreground)]">{{ $book->penulis }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-[var(--muted-foreground)]">{{ $book->penerbit ?? '-' }}</p>
                            @if($book->tahun_terbit)
                            <p class="text-xs text-[var(--muted-foreground)]/60">{{ $book->tahun_terbit }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($book->kategori)
                            <flux:badge color="indigo" size="sm">{{ $book->kategori }}</flux:badge>
                            @else
                            <span class="text-[var(--muted-foreground)] text-sm">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <flux:badge :color="$book->stok > 0 ? 'green' : 'red'" size="sm">
                                {{ $book->stok }}
                            </flux:badge>
                        </td>
                        @if(auth()->check() && auth()->user()->role === 'admin')
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-1">
                                <flux:button wire:click="editBook({{ $book->id }})" size="xs" variant="ghost" icon="pencil-square" />
                                <flux:button wire:click="confirmDelete({{ $book->id }})" size="xs" variant="ghost" icon="trash" class="!text-[var(--destructive)]" />
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <svg class="w-14 h-14 text-[var(--muted-foreground)]/20 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                            </svg>
                            <flux:heading size="sm">Belum ada data buku</flux:heading>
                            <flux:text size="sm" class="mt-1 !text-[var(--muted-foreground)]">Mulai dengan menambahkan buku pertama</flux:text>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($books->hasPages())
        <div class="px-6 py-4 border-t border-[var(--border)]">
            {{ $books->links() }}
        </div>
        @endif
    </div>

    {{-- Modal Form Tambah/Edit --}}
    @if($showModal)
    <flux:modal wire:model="showModal" class="max-w-lg">
        <form wire:submit="save" class="space-y-1">
            <flux:heading size="lg">{{ $isEdit ? 'Edit Buku' : 'Tambah Buku Baru' }}</flux:heading>
            <flux:text class="!text-[var(--muted-foreground)]">{{ $isEdit ? 'Perbarui informasi buku' : 'Isi detail buku yang akan ditambahkan' }}</flux:text>

            <div class="space-y-4 mt-4">
                <flux:field>
                    <flux:label>Judul Buku <span class="text-[var(--destructive)]">*</span></flux:label>
                    <flux:input wire:model="judul" placeholder="Masukkan judul buku" />
                    @error('judul') <flux:error>{{ $message }}</flux:error> @enderror
                </flux:field>

                <flux:field>
                    <flux:label>Penulis <span class="text-[var(--destructive)]">*</span></flux:label>
                    <flux:input wire:model="penulis" placeholder="Nama penulis" />
                    @error('penulis') <flux:error>{{ $message }}</flux:error> @enderror
                </flux:field>

                <div class="grid grid-cols-2 gap-4">
                    <flux:field>
                        <flux:label>Penerbit</flux:label>
                        <flux:input wire:model="penerbit" placeholder="Nama penerbit" />
                    </flux:field>
                    <flux:field>
                        <flux:label>Tahun Terbit</flux:label>
                        <flux:input type="number" wire:model="tahun_terbit" placeholder="2024" />
                    </flux:field>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <flux:field>
                        <flux:label>ISBN</flux:label>
                        <flux:input wire:model="isbn" placeholder="978-xxx-xxx" />
                    </flux:field>
                    <flux:field>
                        <flux:label>Stok <span class="text-[var(--destructive)]">*</span></flux:label>
                        <flux:input type="number" wire:model="stok" min="0" />
                        @error('stok') <flux:error>{{ $message }}</flux:error> @enderror
                    </flux:field>
                </div>

                <flux:field>
                    <flux:label>Kategori</flux:label>
                    <flux:input wire:model="kategoriInput" placeholder="Fiksi, Non-Fiksi, Sejarah, dll" />
                </flux:field>

                <flux:field>
                    <flux:label>Deskripsi</flux:label>
                    <flux:textarea wire:model="deskripsi" rows="3" placeholder="Deskripsi singkat tentang buku" />
                </flux:field>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <flux:button type="button" wire:click="closeModal" variant="ghost">
                    Batal
                </flux:button>
                <flux:button type="submit" variant="primary">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Buku' }}
                </flux:button>
            </div>
        </form>
    </flux:modal>
    @endif

    {{-- Modal Konfirmasi Hapus --}}
    @if($showDeleteModal)
    <flux:modal wire:model="showDeleteModal" class="max-w-sm">
        <div class="text-center">
            <div class="mx-auto w-14 h-14 bg-[var(--destructive)]/10 rounded-full flex items-center justify-center mb-4">
                <svg class="w-7 h-7 text-[var(--destructive)]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
            </div>
            <flux:heading size="lg">Hapus Buku</flux:heading>
            <flux:text class="mt-2 !text-[var(--muted-foreground)]">
                Apakah Anda yakin ingin menghapus buku ini? Tindakan ini tidak dapat dibatalkan.
            </flux:text>
            <div class="flex gap-3 mt-6">
                <flux:button wire:click="$set('showDeleteModal', false)" variant="ghost" class="flex-1">
                    Batal
                </flux:button>
                <flux:button wire:click="deleteBook" variant="danger" class="flex-1">
                    Ya, Hapus
                </flux:button>
            </div>
        </div>
    </flux:modal>
    @endif
</div>