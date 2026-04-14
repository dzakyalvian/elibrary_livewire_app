<?php

namespace App\Livewire\History;

use App\Models\Loan;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    public function render()
    {
        return view('livewire.history.index', [
            'histories' => Loan::with(['user', 'book'])
                ->where('status', 'dikembalikan') // Hanya ambil yang sudah selesai
                ->whereHas('book', function ($q) {
                    $q->where('books.judul', 'like', '%' . $this->search . '%');
                })
                ->orWhereHas('user', function ($q) {
                    $q->where('users.name', 'like', '%' . $this->search . '%');
                })
                ->latest('tanggal_dikembalikan')
                ->paginate(10),
        ]);
    }
}
