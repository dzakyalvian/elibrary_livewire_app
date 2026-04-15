<?php

namespace App\Livewire;

use App\Models\Book;
use Livewire\Component;
use Livewire\WithPagination;

class LandingPage extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedBook = null;
    public $recommendations = [];
    public $rating = 5;
    public $komentar = '';

    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function toggleWishlist($bookId)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        auth()->user()->wishlists()->toggle($bookId);
        $this->dispatch('toast', message: 'Koleksi diperbarui!');
    }

    public function showBookDetails($id)
    {
        // Hapus 'category' dari with() karena kamu tidak punya relasi tersebut
        $this->selectedBook = Book::with(['reviews.user'])->findOrFail($id);

        // Perbaikan: Gunakan kolom 'kategori' sesuai hasil Tinker
        $this->recommendations = Book::where('kategori', $this->selectedBook->kategori)
            ->where('id', '!=', $id)
            ->limit(4)
            ->get();

        $this->dispatch('modal-open', name: 'book-details');
    }

    public function storeReview($bookId)
    {
        if (!auth()->check()) return redirect()->route('login');

        $this->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|min:5',
        ]);

        \App\Models\Review::updateOrCreate(
            ['user_id' => auth()->id(), 'book_id' => $bookId],
            ['rating' => $this->rating, 'komentar' => $this->komentar]
        );

        $this->reset(['komentar', 'rating']);

        // Refresh data buku tanpa memanggil relasi 'category'
        $this->selectedBook = Book::with(['reviews.user'])->findOrFail($bookId);

        $this->dispatch('toast', message: 'Ulasan berhasil dikirim!');
    }

    public function render()
    {
        // Hapus 'category' dari eager loading
        $topRatedBooks = Book::with(['reviews'])
            ->withAvg('reviews', 'rating')
            ->orderByDesc('reviews_avg_rating')
            ->limit(4)
            ->get();

        $books = Book::with(['reviews'])
            ->where(function ($query) {
                $query->where('judul', 'like', '%' . $this->search . '%')
                    ->orWhere('penulis', 'like', '%' . $this->search . '%')
                    ->orWhere('kategori', 'like', '%' . $this->search . '%'); // Tambah pencarian kategori
            })
            ->latest()
            ->paginate(8);

        return view('livewire.landing-page', [
            'books' => $books,
            'topRatedBooks' => $topRatedBooks
        ])->layout('layouts.guest');
    }
}
