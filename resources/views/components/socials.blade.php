@php
    $socials = [
        'github' => [
            'link' => 'https://github.com/nickhdillon',
            'label' => 'GitHub',
        ],
        'linkedIn' => [
            'link' => 'https://www.linkedin.com/in/nickhdillon',
            'label' => 'LinkedIn',
        ],
        'x' => [
            'link' => 'https://x.com/nickhdillon',
            'label' => 'X',
        ],
    ];
@endphp

<div class="flex gap-5 font-code text-[12px] text-muted">
    @foreach ($socials as $social)
        <a href="{{ $social['link'] }}" target="_blank" class="transition-colors hover:text-ink">
            {{ $social['label'] }} ↗
        </a>
    @endforeach
</div>
