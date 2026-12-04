@php
    use Carbon\Carbon;

    $timezone = 'America/Chicago';

    $calculate_duration = function (string $start, ?string $end = null) use ($timezone): string {    
        $start_date = Carbon::parse($start, $timezone);
        $end_date = $end ? Carbon::parse($end, $timezone) : Carbon::now($timezone);

        $diff = $start_date->diff($end_date);

        $years = $diff->y;
        $months = $diff->m;
    
        return collect([
            $years ? "{$years} " . ($years === 1 ? 'year' : 'yrs') : null,
            $months ? "{$months} " . ($months === 1 ? 'month' : 'mos') : null,
        ])->filter()->implode(' ');
    };

    $experiences = [
        [
            'url' => 'http://graymedia.com/',
            'company' => 'Gray Media',
            'positions' => [
                [
                    'title' => 'Associate Software Developer',
                    'time' => 'Oct 2025 - Present',
                    'start_date' => '2025-10-20',
                    'end_date' => null,
                    'duration' => $calculate_duration('2025-10-20'),
                ],
                [
                    'title' => 'Digital Applications Developer',
                    'time' => 'Apr 2023 - Oct 2025',
                    'start_date' => '2023-04-24',
                    'end_date' => '2025-10-19',
                    'duration' => $calculate_duration('2023-04-24', '2025-10-19'),
                ]
            ],
        ],
        [
            'url' => 'https://www.buildonline.io',
            'company' => 'Build Online',
            'positions' => [
                [
                    'title' => 'Full Stack Developer',
                    'time' => 'May 2021 - Jul 2021',
                    'start_date' => '2021-05-01',
                    'end_date' => '2021-07-01',
                    'duration' => $calculate_duration('2021-05-01', '2021-07-01'),
                ],
            ],
        ],
    ];

    $positions = collect($experiences)->flatMap(
        fn (array $experience): array => collect($experience['positions'])
            ->map(fn (array $position): array => [
                ...$position,
                'company' => $experience['company'],
                'url' => $experience['url'],
            ])
            ->all()
    );
@endphp

<section id="work" class="pt-30">
    <x-eyebrow number="01" label="Work" />

    <h2 class="mt-3.5 text-[28px] font-semibold tracking-[-0.02em]">
        Where I've worked
    </h2>

    <ol class="mt-11">
        @foreach ($positions as $position)
            <li class="group grid grid-cols-[24px_minmax(0,1fr)] items-start sm:grid-cols-[200px_48px_1fr]">
                <div class="hidden pt-1.5 text-right font-code text-[12px] leading-[1.7] text-muted sm:block">
                    {{ $position['time'] }}

                    <small class="block text-[11px] text-dim">
                        {{ $position['duration'] }}
                    </small>
                </div>

                <div class="relative flex justify-center self-stretch before:absolute before:inset-y-0 before:left-1/2 before:w-px before:bg-rule group-first:before:top-3 group-last:before:bottom-auto group-last:before:h-3">
                    <span
                        @class([
                            'relative mt-[7px] size-[11px] border',
                            'border-ember bg-ember shadow-[0_0_0_5px_rgb(255_106_61/0.16)]' => ! $position['end_date'],
                            'border-[#4a4844] bg-page' => $position['end_date'],
                        ])
                    ></span>
                </div>

                <div class="pb-8 pl-3 group-last:pb-0 sm:pb-11 sm:pl-2">
                    <h3 class="text-[17px] font-semibold tracking-[-0.02em] sm:text-[20px]">
                        {{ $position['title'] }}
                    </h3>

                    <div class="mt-0.5 text-[15px] text-body">
                        at
                        <a href="{{ $position['url'] }}" target="_blank" class="font-medium text-ink transition-colors hover:text-ember">
                            {{ $position['company'] }}
                        </a>
                    </div>

                    <div class="mt-1 font-code text-[11px] text-muted sm:hidden">
                        {{ $position['time'] }} · <span class="text-dim">{{ $position['duration'] }}</span>
                    </div>
                </div>
            </li>
        @endforeach
    </ol>
</section>
