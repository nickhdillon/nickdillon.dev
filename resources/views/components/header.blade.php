<header x-data="{ active: 'work' }" class="flex h-21 items-center justify-between">
    <a href="{{ route('home') }}" class="font-code text-[13px] text-muted">
        <span class="font-medium text-ink">nickdillon</span>.dev
    </a>

    <nav class="flex gap-5 text-[14px] text-muted sm:gap-7">
        <x-nav-link name="work">Work</x-nav-link>

        <x-nav-link name="projects">Projects</x-nav-link>

        <x-nav-link name="contact">Contact</x-nav-link>
    </nav>
</header>
