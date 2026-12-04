@props(['name'])

<a
    href="#{{ $name }}"
    x-on:click="active = '{{ $name }}'"
    class="transition-colors duration-150 hover:text-ink"
    :class="active === '{{ $name }}' && 'text-ink'"
>
    {{ $slot }}
</a>
