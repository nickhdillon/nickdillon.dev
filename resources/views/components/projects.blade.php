@php
    $projects = [
        'over-watch' => [
            'url' => 'https://over-watch.co',
            'image' => 'overwatch.png',
            'title' => 'Overwatch',
            'description' => 'Project and ticket tracking for small teams. Boards, tickets and releases in one place.',
            'color' => 'group-hover:text-violet-400 group-focus-visible:text-violet-400',
            'technologies' => ['Tailwind CSS', 'Alpine.js', 'Livewire', 'Laravel'],
        ],
        'pure-finance' => [
            'url' => 'https://pure-finance.app',
            'image' => 'pure-finance.png',
            'title' => 'Pure Finance',
            'description' => 'A distraction-free way to track finances and understand where your money goes.',
            'color' => 'group-hover:text-[#06D492] group-focus-visible:text-[#06D492]',
            'technologies' => ['Tailwind CSS', 'Alpine.js', 'Livewire', 'Laravel'],
        ],
        'audio-archive' => [
            'url' => 'https://audio-archive.app',
            'image' => 'audio-archive.png',
            'title' => 'Audio Archive',
            'description' => 'Upload your own music library, sort it into playlists and stream it from any device.',
            'color' => 'group-hover:text-[#FFB900] group-focus-visible:text-[#FFB900]',
            'technologies' => ['Tailwind CSS', 'Alpine.js', 'Livewire', 'Laravel'],
        ],
        'before-you-buy' => [
            'url' => 'https://beforeyoubuy.cc',
            'image' => 'beforeyoubuy.png',
            'title' => 'Before You Buy',
            'description' => 'Keep track of what you and the people you care about already own before buying something twice.',
            'color' => 'group-hover:text-orange-600 group-focus-visible:text-orange-600',
            'technologies' => ['Tailwind CSS', 'Alpine.js', 'Livewire', 'Laravel'],
        ],
    ];

    $featured = $projects['over-watch'];

    $others = collect($projects)->except('over-watch');

    $board = [
        'Open' => [3, [
            ['OW-142', [80, 55], false],
            ['OW-147', [65], false],
            ['OW-151', [90, 40], false],
        ]],
        'In Progress' => [2, [
            ['OW-138', [75, 60], true],
            ['OW-140', [70], false],
        ]],
        'Done' => [4, [
            ['OW-129', [85], false],
            ['OW-131', [60, 45], false],
            ['OW-134', [72], false],
        ]],
    ];
@endphp

<section id="projects" class="pt-30">
    <x-eyebrow number="02" label="Projects" />

    <h2 class="mt-3.5 text-[28px] font-semibold tracking-[-0.02em]">
        Things I've built
    </h2>

    <a
        href="{{ $featured['url'] }}"
        target="_blank"
        class="group mt-11 grid gap-10 rounded-[18px] border border-rule bg-surface bg-[radial-gradient(560px_300px_at_90%_0%,rgb(167_139_250/0.10),transparent_70%)] p-7 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.2fr)]"
    >
        <div class="flex flex-col">
            <x-project-head :project="$featured" />

            <div class="mt-7 font-code text-[11.5px] uppercase tracking-[0.04em] text-violet-400">
                Featured
            </div>

            <h3 class="mt-1.5 text-[28px] font-semibold tracking-[-0.02em]">
                {{ $featured['title'] }}
            </h3>

            <p class="mt-2.5 max-w-90 text-[15px] text-soft">
                {{ $featured['description'] }}
            </p>

            <x-project-tech :technologies="$featured['technologies']" />
        </div>

        <div aria-hidden="true" class="flex flex-col gap-3 rounded-xl border border-[#2c2838] bg-[#17151d] p-3.5">
            <div class="flex items-center gap-1.5">
                <span class="size-2 rounded-full bg-[#2e2a3a]"></span>
                <span class="size-2 rounded-full bg-[#2e2a3a]"></span>
                <span class="size-2 rounded-full bg-[#2e2a3a]"></span>

                <span class="ml-2.5 font-code text-[11px] text-[#8f87a8]">Release 2.4 board</span>
            </div>

            <div class="grid grid-cols-3 gap-2.5">
                @foreach ($board as $column => [$count, $tickets])
                    <div class="flex flex-col gap-[7px]">
                        <div class="flex justify-between px-0.5 pb-0.5 font-code text-[10.5px] uppercase tracking-[0.04em] text-[#8f87a8]">
                            {{ $column }} <span>{{ $count }}</span>
                        </div>

                        @foreach ($tickets as [$ticket, $bars, $active])
                            <div
                                @class([
                                    'flex flex-col gap-[7px] rounded-lg border px-[9px] py-2',
                                    'border-violet-400 bg-[#262036]' => $active,
                                    'border-[#2c2838] bg-[#1f1c28]' => ! $active,
                                    'opacity-60' => $column === 'Done',
                                ])
                            >
                                @foreach ($bars as $width)
                                    <span
                                        @class([
                                            'block h-[5px] rounded-[3px]',
                                            'bg-violet-400' => $active && $loop->first,
                                            'bg-[#3a3450]' => ! ($active && $loop->first),
                                        ])
                                        style="width: {{ $width }}%"
                                    ></span>
                                @endforeach

                                <div class="flex items-center justify-between font-code text-[9.5px] text-[#6f6889]">
                                    {{ $ticket }}

                                    <span @class(['size-3.5 rounded-full bg-violet-400', 'opacity-45' => ! $active])></span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </a>

    <div class="mt-5 grid gap-5 md:grid-cols-3">
        @foreach ($others as $project)
            <a
                href="{{ $project['url'] }}"
                target="_blank"
                class="group flex min-h-75 flex-col rounded-[18px] border border-rule bg-surface p-6"
            >
                <x-project-head :project="$project" size="sm" />

                <h3 class="mt-6 text-[20px] font-semibold tracking-[-0.02em]">
                    {{ $project['title'] }}
                </h3>

                <p class="mt-2 max-w-90 text-[14.5px] text-soft">
                    {{ $project['description'] }}
                </p>

                <x-project-tech :technologies="$project['technologies']" />
            </a>
        @endforeach
    </div>
</section>
