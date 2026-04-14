<section class="space-y-6">
    <header>
        <flux:heading size="lg">Hapus Akun</flux:heading>
        <flux:text class="mt-1 !text-[var(--muted-foreground)]">
            Setelah akun Anda dihapus, semua data akan dihapus secara permanen. Pastikan Anda telah mengunduh data yang ingin disimpan sebelum menghapus akun.
        </flux:text>
    </header>

    <flux:modal.trigger name="confirm-user-deletion">
        <flux:button variant="danger">Hapus Akun</flux:button>
    </flux:modal.trigger>

    <flux:modal name="confirm-user-deletion" class="max-w-md" :show="$errors->userDeletion->isNotEmpty()">
        <form method="post" action="{{ route('profile.destroy') }}" class="space-y-6">
            @csrf
            @method('delete')

            <div>
                <flux:heading size="lg">Yakin ingin menghapus akun?</flux:heading>
                <flux:text class="mt-2 !text-[var(--muted-foreground)]">
                    Setelah akun dihapus, semua data akan dihapus secara permanen. Masukkan password untuk mengkonfirmasi penghapusan akun.
                </flux:text>
            </div>

            <flux:field>
                <flux:label class="sr-only">Password</flux:label>
                <flux:input id="password" name="password" type="password" placeholder="Password Anda" />
                @if($errors->userDeletion->has('password'))
                    <flux:error>{{ $errors->userDeletion->first('password') }}</flux:error>
                @endif
            </flux:field>

            <div class="flex justify-end gap-3">
                <flux:modal.close>
                    <flux:button variant="ghost">Batal</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="danger">Hapus Akun</flux:button>
            </div>
        </form>
    </flux:modal>
</section>
