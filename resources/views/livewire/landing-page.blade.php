<div>
    {{-- CSS Hack: Memaksa layout guest yang sempit menjadi lebar --}}
    <style>
        .max-w-sm {
            max-width: 100% !important;
        }

        .min-h-screen.flex.items-center {
            align-items: start !important;
            padding: 0 !important;
        }

        .bg-\[var\(--card\)\] {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
        }

        body {
            font-family: 'Inter', sans-serif !important;
        }
    </style>

    <div class="w-full">
        {{-- Hero Section --}}
        <section class="py-20 px-6 text-center bg-zinc-50 dark:bg-[#111111] border-b border-zinc-200 dark:border-zinc-800">
            <div class="max-w-4xl mx-auto">
                <div class="flex justify-center mb-6">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-[var(--primary)] text-[var(--primary-foreground)] shadow-lg">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                </div>

                <flux:heading size="xl" class="mb-4">E-Library: Wawasan Tanpa Batas</flux:heading>
                <flux:subheading size="lg" class="mb-8 max-w-2xl mx-auto">Jelajahi ribuan koleksi buku digital dan fisik dengan mudah.</flux:subheading>

                <div class="max-w-lg mx-auto">
                    <flux:input
                        wire:model.live.debounce.300ms="search"
                        icon="magnifying-glass"
                        placeholder="Cari judul buku atau pengarang..."
                        class="shadow-sm" />
                </div>
            </div>
        </section>

        <main class="max-w-7xl mx-auto py-16 px-6">

            {{-- FITUR BARU: Top Rated Books Section --}}
            @if($topRatedBooks->count() > 0 && !$search)
            <div class="mb-16">
                <div class="flex items-center gap-2 mb-6">
                    <flux:icon name="fire" variant="solid" class="text-orange-500 size-6" />
                    <flux:heading size="lg">Buku Terpopuler</flux:heading>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($topRatedBooks as $topBook)
                    <div wire:click="showBookDetails({{ $topBook->id }})" class="group cursor-pointer p-4 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 hover:border-orange-500/50 transition-all">
                        <div class="flex gap-4">
                            <div class="w-20 h-28 bg-zinc-100 dark:bg-zinc-800 rounded-lg flex-shrink-0 flex items-center justify-center">
                                <flux:icon name="book-open" class="size-8 text-zinc-400" />
                            </div>
                            <div class="flex flex-col justify-between py-1">
                                <div>
                                    <div class="flex items-center gap-1 mb-1">
                                        <flux:icon name="star" variant="solid" class="size-3 text-yellow-400" />
                                        <span class="text-xs font-bold">{{ round($topBook->reviews_avg_rating, 1) }}</span>
                                    </div>
                                    <h4 class="text-sm font-bold line-clamp-2 leading-tight group-hover:text-orange-500">{{ $topBook->judul }}</h4>
                                    <p class="text-[10px] text-zinc-500 mt-1">{{ $topBook->penulis }}</p>
                                </div>
                                <span class="text-[10px] font-bold text-orange-500 uppercase tracking-tighter italic">Top Choice</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <flux:separator class="mt-12" variant="subtle" />
            </div>
            @endif

            {{-- Katalog Utama --}}
            <div class="flex items-center justify-between mb-10">
                <div>
                    <flux:heading size="lg">Koleksi Buku Terbaru</flux:heading>
                    <flux:subheading>Menampilkan buku-buku yang tersedia di perpustakaan kami.</flux:subheading>
                </div>
                <div class="flex gap-2">
                    @guest
                    <flux:button href="{{ route('login') }}" variant="ghost" size="sm">Masuk</flux:button>
                    <flux:button href="{{ route('register') }}" variant="primary" size="sm">Daftar</flux:button>
                    @else
                    <flux:button href="{{ route('dashboard') }}" variant="subtle" size="sm" icon="layout-grid">Dashboard</flux:button>
                    @endguest
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @forelse ($books as $book)
                <flux:card class="relative flex flex-col h-full hover:shadow-lg transition-all duration-300 group border-[var(--border)] bg-[var(--card)] overflow-hidden">
                    <div class="absolute top-3 right-3 z-10">
                        <button wire:click.stop="toggleWishlist({{ $book->id }})" class="p-2 rounded-full bg-white/90 dark:bg-zinc-900/90 backdrop-blur-md shadow-sm border border-zinc-200 dark:border-zinc-700 hover:scale-110 active:scale-95 transition-all duration-200 group/heart">
                            @php $isFavorited = auth()->check() && $book->isWishlistedBy(auth()->user()); @endphp
                            <flux:icon name="heart" variant="{{ $isFavorited ? 'solid' : 'outline' }}" class="size-5 {{ $isFavorited ? 'text-red-500' : 'text-zinc-400 group-hover/heart:text-red-400' }}" />
                        </button>
                    </div>

                    <div class="flex-1">
                        <div class="relative aspect-[3/4] mb-4 bg-zinc-100 dark:bg-zinc-800/50 border border-zinc-200 dark:border-zinc-700 rounded-xl flex items-center justify-center group-hover:bg-zinc-200 dark:group-hover:bg-zinc-700 transition-colors overflow-hidden">
                            <flux:icon name="book-open" variant="outline" class="size-12 text-zinc-400 group-hover:scale-110 transition-transform duration-500" />
                            @if($book->category)
                            <div class="absolute bottom-2 left-2">
                                <span class="px-2 py-1 text-[10px] font-bold uppercase bg-zinc-900/10 dark:bg-white/10 backdrop-blur-md rounded-md text-zinc-600 dark:text-zinc-300">{{ $book->category->name }}</span>
                            </div>
                            @endif
                        </div>
                        <div class="px-1">
                            <div class="flex items-center gap-1 mb-1">
                                <flux:icon name="star" variant="solid" class="size-3 text-yellow-400" />
                                <span class="text-xs font-bold text-zinc-600 dark:text-zinc-400">{{ $book->average_rating > 0 ? $book->average_rating : 'Baru' }}</span>
                                <span class="text-[10px] text-zinc-400">({{ $book->reviews->count() }})</span>
                            </div>
                            <flux:heading size="md" class="line-clamp-2 min-h-[3rem] group-hover:text-[var(--primary)] transition-colors">{{ $book->judul }}</flux:heading>
                            <flux:subheading class="mt-1 flex items-center gap-1">
                                <flux:icon name="user" variant="mini" class="size-3" />{{ $book->penulis }}
                            </flux:subheading>
                        </div>
                    </div>

                    <div class="mt-6">
                        <flux:button wire:click="showBookDetails({{ $book->id }})" variant="subtle" full class="group-hover:bg-[var(--primary)] group-hover:text-[var(--primary-foreground)]">Lihat Detail</flux:button>
                    </div>
                </flux:card>
                @empty
                <div class="col-span-full py-24 text-center border-2 border-dashed border-zinc-200 dark:border-zinc-800 rounded-3xl">
                    <flux:icon name="magnifying-glass" class="size-10 mx-auto mb-4 text-zinc-300" />
                    <flux:heading>Tidak ada buku ditemukan</flux:heading>
                </div>
                @endforelse
            </div>

            <div class="mt-16">{{ $books->links() }}</div>
        </main>
    </div>

    {{-- Modal Detail Buku --}}
    <flux:modal name="book-details" class="md:w-[600px]">
        @if($selectedBook)
        <div class="space-y-6">
            <div class="flex gap-6">
                <div class="w-32 h-44 bg-zinc-100 dark:bg-zinc-800 rounded-xl flex-shrink-0 flex items-center justify-center border border-zinc-200 dark:border-zinc-700 shadow-sm">
                    <flux:icon name="book-open" variant="outline" class="size-12 text-zinc-300" />
                </div>
                <div class="flex-1 py-2">
                    <flux:heading size="xl" class="leading-tight">{{ $selectedBook->judul }}</flux:heading>
                    <flux:subheading size="lg" class="mt-2">{{ $selectedBook->penulis }}</flux:subheading>
                    <div class="flex items-center gap-4 mt-4 text-xs font-bold text-zinc-500 uppercase tracking-widest">
                        <span>STOK: {{ $selectedBook->stok }}</span>
                        <span>TAHUN: {{ $selectedBook->tahun_terbit ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <flux:separator variant="subtle" />

            {{-- Ulasan Section --}}
            <div class="space-y-4">
                <flux:heading size="sm">Ulasan Pembaca</flux:heading>
                @auth
                <div class="space-y-3 p-4 bg-zinc-50 dark:bg-zinc-900/50 rounded-2xl border border-zinc-200 dark:border-zinc-800">
                    <div class="flex items-center gap-2">
                        <label class="text-xs font-bold text-zinc-500">Beri Rating:</label>
                        <select wire:model="rating" class="text-xs rounded-lg bg-white dark:bg-zinc-800 border-zinc-200 dark:border-zinc-700 focus:ring-0">
                            <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                            <option value="4">⭐⭐⭐⭐ (4)</option>
                            <option value="3">⭐⭐⭐ (3)</option>
                            <option value="2">⭐⭐ (2)</option>
                            <option value="1">⭐ (1)</option>
                        </select>
                    </div>
                    <flux:textarea wire:model="komentar" placeholder="Tulis pendapatmu tentang buku ini..." rows="2" />
                    <flux:button wire:click="storeReview({{ $selectedBook->id }})" variant="primary" size="sm">Kirim Ulasan</flux:button>
                </div>
                @endauth

                <div class="max-h-40 overflow-y-auto space-y-3 pr-2 custom-scrollbar">
                    @forelse($selectedBook->reviews()->latest()->get() as $rev)
                    <div class="text-sm p-3 bg-zinc-50 dark:bg-zinc-900/30 rounded-xl border border-zinc-100 dark:border-zinc-800">
                        <div class="flex justify-between items-center mb-1">
                            <span class="font-bold text-xs">{{ $rev->user->name }}</span>
                            <div class="flex text-[10px]">{{ str_repeat('⭐', $rev->rating) }}</div>
                        </div>
                        <p class="text-zinc-600 dark:text-zinc-400 text-xs leading-relaxed">{{ $rev->komentar }}</p>
                    </div>
                    @empty
                    <p class="text-center text-xs text-zinc-400 py-4 italic">Belum ada ulasan.</p>
                    @endforelse
                </div>
            </div>

            <flux:separator variant="subtle" />

            {{-- Rekomendasi Section --}}
            <div class="space-y-4">
                <flux:heading size="sm">Mungkin Anda Juga Suka</flux:heading>
                <div class="grid grid-cols-2 gap-3">
                    @forelse($recommendations as $rec)
                    <div wire:click="showBookDetails({{ $rec->id }})" class="flex items-center gap-3 p-2 rounded-xl border border-zinc-100 dark:border-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-900 cursor-pointer transition-colors">
                        <div class="w-10 h-14 bg-zinc-100 dark:bg-zinc-800 rounded flex-shrink-0 flex items-center justify-center">
                            <flux:icon name="book-open" variant="mini" class="size-4 text-zinc-400" />
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold truncate dark:text-zinc-200">{{ $rec->judul }}</p>
                            <p class="text-[9px] text-zinc-500 truncate">{{ $rec->penulis }}</p>
                        </div>
                    </div>
                    @empty
                    <p class="text-[10px] text-zinc-400 italic col-span-2">Tidak ada rekomendasi.</p>
                    @endforelse
                </div>
            </div>

            <div class="flex gap-3 pt-4 border-t border-zinc-100 dark:border-zinc-800">
                <flux:spacer />
                <flux:button variant="ghost" x-on:click="$dispatch('modal-close', { name: 'book-details' })">Kembali</flux:button>
                @auth
                <flux:button href="{{ route('dashboard') }}" variant="primary">Pinjam Sekarang</flux:button>
                @else
                <flux:button href="{{ route('register') }}" variant="primary">Daftar untuk Meminjam</flux:button>
                @endauth
            </div>
        </div>
        @endif
    </flux:modal>
</div>