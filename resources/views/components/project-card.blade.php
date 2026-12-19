@props([
    'project',
    'variant' => 'grid',
])

@php
    $isLarge = $variant === 'featured-large';
    $aspectClass = $isLarge ? 'aspect-[16/9]' : 'aspect-[16/10]';
@endphp

<article
    data-project-card
    data-category="{{ $project['category'] }}"
    data-reveal
    {{ $attributes->merge(['class' => 'group flex flex-col border border-[#333333] bg-[#1A1A1A]/70 transition-colors duration-300 hover:border-[#F5F5F0]/40']) }}
>
    <!-- Visual Preview Frame -->
    <a
        href="{{ route('projects.show', ['slug' => $project['slug']]) }}"
        data-cursor-interactive
        class="project-media-frame block w-full {{ $aspectClass }}"
    >
        @if ($project['thumbnail_exists'] && ! empty($project['thumbnail_url']))
            <img
                src="{{ $project['thumbnail_url'] }}"
                alt="{{ $project['title'] }} preview screenshot"
                loading="lazy"
                decoding="async"
                data-parallax-image
                class="h-full w-full object-cover"
            >
        @else
            <x-placeholder-frame
                :label="$project['title']"
                :path="$project['thumbnail']"
                :index="$project['display_number']"
                :aspect="$aspectClass"
                class="border-0"
            />
        @endif

        <!-- Oversized index badge -->
        <span
            aria-hidden="true"
            class="pointer-events-none absolute top-4 left-4 bg-[#111111]/90 px-2.5 py-1 font-mono-meta text-xs tracking-[0.14em] text-[#C6FF4D] backdrop-blur-sm"
        >
            {{ $project['display_number'] }}
        </span>
    </a>

    <!-- Editorial Metadata & Copy -->
    <div class="flex flex-1 flex-col justify-between p-6 sm:p-8">
        <div>
            <div class="flex flex-wrap items-center justify-between gap-2 font-mono-meta text-[11px] tracking-[0.14em] uppercase text-[#A3A3A3]">
                <span>{{ $project['category'] }}</span>
                @if ($project['year'])
                    <span>{{ $project['year'] }}</span>
                @endif
            </div>

            <h3 class="mt-3 font-display {{ $isLarge ? 'text-2xl sm:text-4xl' : 'text-xl sm:text-2xl' }} font-semibold tracking-tight text-[#F5F5F0] transition-colors group-hover:text-[#C6FF4D]">
                <a href="{{ route('projects.show', ['slug' => $project['slug']]) }}" data-cursor-interactive>
                    {{ $project['title'] }}
                </a>
            </h3>

            @if ($project['short_description'] !== '')
                <p class="mt-3 text-sm leading-relaxed text-[#A3A3A3] {{ $isLarge ? 'max-w-2xl sm:text-base' : '' }}">
                    {{ $project['short_description'] }}
                </p>
            @endif

            @if (count($project['technologies']) > 0)
                <ul class="mt-5 flex flex-wrap gap-2" aria-label="Technologies used">
                    @foreach ($project['technologies'] as $tech)
                        <li class="border border-[#333333] bg-[#111111] px-2.5 py-1 font-mono-meta text-[11px] text-[#F5F5F0]/85">
                            {{ $tech }}
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="mt-7 flex flex-wrap items-center justify-between gap-4 border-t border-[#333333] pt-5">
            <a
                href="{{ route('projects.show', ['slug' => $project['slug']]) }}"
                data-cursor-interactive
                class="inline-flex items-center gap-2 font-mono-meta text-xs tracking-[0.14em] uppercase text-[#F5F5F0] transition-colors hover:text-[#C6FF4D]"
            >
                <span>View Case Study</span>
                <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
            </a>

            <div class="flex items-center gap-4 font-mono-meta text-[11px] tracking-[0.12em] uppercase">
                @if ($project['live_url'])
                    <a
                        href="{{ $project['live_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        data-cursor-interactive
                        class="text-[#C6FF4D] transition-opacity hover:opacity-80"
                    >
                        Live Site &nearr;
                    </a>
                @endif

                @if ($project['github_url'])
                    <a
                        href="{{ $project['github_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        data-cursor-interactive
                        class="text-[#A3A3A3] transition-colors hover:text-[#F5F5F0]"
                    >
                        GitHub &nearr;
                    </a>
                @endif
            </div>
        </div>
    </div>
</article>
