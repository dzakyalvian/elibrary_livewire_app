<?php

namespace App\Livewire;

use Livewire\Component;

class WishlistPage extends Component
{

    public function render()
    {
        return view('livewire.wishlist-page', [
            'books' => auth()->user()->wishlists()->paginate(12)
        ])->layout('layouts.app'); // Menggunakan layout dashboard (bukan guest)
    }
}
