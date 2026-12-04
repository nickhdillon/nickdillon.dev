@props(['number' => null, 'label'])

<div {{ $attributes->class('flex items-center gap-2.5 font-code text-[12px] uppercase tracking-[0.04em] text-muted') }}>
    <x-marker class="size-1.5" />

    @if ($number)
        {{ $number }} —
    @endif

    {{ $label }}
</div>
