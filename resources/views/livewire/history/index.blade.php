<div class="space-y-6">
    <header>
        <flux:heading size="xl">Riwayat Peminjaman</flux:heading>
        <flux:subheading>Catatan lengkap transaksi buku yang telah selesai.</flux:subheading>
    </header>

    <flux:card class="space-y-4">
        <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass"
            placeholder="Cari nama peminjam atau judul buku..." />

        <flux:table>
            <flux:table.columns>
                <flux:table.column>Peminjam</flux:table.column>
                <flux:table.column>Buku</flux:table.column>
                <flux:table.column>Tgl Pinjam</flux:table.column>
                <flux:table.column>Tgl Kembali</flux:table.column>
                <flux:table.column>Status Akhir</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse($histories as $history)
                    <flux:table.row :key="$history->id">
                        <flux:table.cell>{{ $history->user->name }}</flux:table.cell>
                        <flux:table.cell class="italic text-zinc-500">{{ $history->book->judul }}</flux:table.cell>
                        <flux:table.cell>{{ \Carbon\Carbon::parse($history->tanggal_pinjam)->format('d/m/Y') }}
                        </flux:table.cell>
                        <flux:table.cell>{{ \Carbon\Carbon::parse($history->tanggal_dikembalikan)->format('d/m/Y') }}
                        </flux:table.cell>

                        <flux:table.cell>
                            @php
                                // Cek apakah saat dikembalikan statusnya melewati deadline
                                $terlambat = \Carbon\Carbon::parse($history->tanggal_dikembalikan)
                                    ->gt(\Carbon\Carbon::parse($history->tanggal_kembali));
                            @endphp

                            @if($terlambat)
                                <flux:badge size="sm" color="red" variant="subtle">Kembali Terlambat</flux:badge>
                            @else
                                <flux:badge size="sm" color="green" variant="subtle">Tepat Waktu</flux:badge>
                            @endif
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="5" class="text-center py-10">Belum ada riwayat transaksi.
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <div class="mt-4">
            {{ $histories->links() }}
        </div>
    </flux:card>
</div>
