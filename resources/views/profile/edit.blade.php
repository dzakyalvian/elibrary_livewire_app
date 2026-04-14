<x-app-layout>
    <div class="max-w-3xl mx-auto">
        <div class="mb-8">
            <flux:heading size="xl">Profil</flux:heading>
            <flux:text class="mt-1 !text-[var(--muted-foreground)]">Kelola informasi akun Anda</flux:text>
        </div>

        <div class="space-y-6">
            <div class="bg-[var(--card)] text-[var(--card-foreground)] rounded-xl border border-[var(--border)] p-6">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="bg-[var(--card)] text-[var(--card-foreground)] rounded-xl border border-[var(--border)] p-6">
                @include('profile.partials.update-password-form')
            </div>

            <div class="bg-[var(--card)] text-[var(--card-foreground)] rounded-xl border border-[var(--border)] p-6">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
