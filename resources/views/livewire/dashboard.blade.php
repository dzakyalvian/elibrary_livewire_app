
<div>
    @if (auth()->user()->role === 'admin')
        <livewire:admin.dashboard />
    @elseif (auth()->user()->role === 'user')
        <livewire:user.dashboard />
    @else
        {{-- Penanganan jika role tidak terdefinisi --}}
        <p>Role tidak dikenali. Silakan hubungi admin.</p>
    @endif
</div>
