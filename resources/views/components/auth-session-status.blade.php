@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'text-sm font-medium text-[var(--success)]']) }}>
        {{ $status }}
    </div>
@endif
