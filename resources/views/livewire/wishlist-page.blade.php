<div class="py-12">
    <div class="max-w-7xl mx-auto px-6">
        <div class="mb-10 flex items-center justify-between">
            <div>
                <flux:heading size="xl">Koleksi Favorit Saya</flux:heading>
                <flux:subheading>Buku-buku yang telah Anda tandai untuk dibaca nanti.</flux:subheading>
            </div>
            <flux:button href="{{ route('landing') }}" variant="ghost" icon="arrow-left">Kembali ke Katalog</flux:button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @forelse ($books as $book)
            <flux:card class="relative flex flex-col h-full hover:shadow-md transition-shadow group">
                {{-- Tombol Hapus (Heart Solid) --}}
                <div class="absolute top-3 right-3 z-10">
                    <button
                        wire:click="toggleWishlist({{ $book->id }})"
                        class="p-2 rounded-full bg-white/90 dark:bg-zinc-900/90 shadow-sm border border-zinc-200 dark:border-zinc-700 hover:scale-110 transition-transform">
                        <flux:icon name="heart" variant="solid" class="size-5 text-red-500" />
                    </button>
                </div>

                <div class="flex-1">
                    <div class="aspect-[3/4] mb-4 bg-zinc-100 dark:bg-zinc-800 rounded-xl flex items-center justify-center">
                        <flux:icon name="book-open" variant="outline" class="size-12 text-zinc-400" />
                    </div>

                    <flux:heading size="md" class="line-clamp-2">{{ $book->judul }}</flux:heading>
                    <flux:subheading class="mt-1">{{ $book->penulis }}</flux:subheading>
                </div>

                <div class="mt-6">
                    {{-- Redirect ke landing page untuk lihat detail (atau buat modal sendiri jika mau) --}}
                    <flux:button href="{{ route('landing') }}" variant="subtle" full>Lihat Detail</flux:button>
                </div>
            </flux:card>
            @empty
            <div class="col-span-full py-20 text-center border-2 border-dashed border-zinc-200 dark:border-zinc-800 rounded-3xl">
                <flux:icon name="heart" class="size-12 mx-auto mb-4 text-zinc-300" />
                <flux:heading>Wishlist Kosong</flux:heading>
                <flux:subheading>Belum ada buku yang Anda sukai.</flux:subheading>
            </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $books->links() }}
        </div>
    </div>
</div>