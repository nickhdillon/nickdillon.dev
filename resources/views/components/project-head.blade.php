@props(['project', 'size' => 'md'])

<div class="flex items-start justify-between">
    <img
        src="{{ asset($project['image']) }}?v={{ filemtime(public_path($project['image'])) }}"
        alt="{{ $project['title'] }}"
        @class([
            'object-cover',
            'size-13 rounded-[13px]' => $size === 'md',
            'size-11 rounded-[11px]' => $size === 'sm',
        ])
    />

    <span class="flex items-center gap-1.5 pt-1 font-code text-[12px] text-muted transition-colors {{ $project['color'] }}">
        {{ Str::after($project['url'], 'https://') }}

        <flux:icon.arrow-up-right variant="micro" class="size-3.5" />
    </span>
</div>
