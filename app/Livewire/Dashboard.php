<?php

namespace App\Livewire;

use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        // Pastikan folder: livewire/user/ dan file: dashboard.blade.php
        return view('livewire.user.dashboard')
            ->layout('layouts.app', ['title' => 'Dashboard']);
    }
}
