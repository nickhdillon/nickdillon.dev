@props(['technologies'])

<ul class="mt-auto flex flex-wrap gap-x-3.5 gap-y-1.5 pt-6 font-code text-[11.5px] text-muted">
    @foreach ($technologies as $technology)
        <li>{{ $technology }}</li>
    @endforeach
</ul>
