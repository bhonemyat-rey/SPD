@extends('layouts.app', [
    'title' => $pageSeo['title'] ?? '',
    'description' => $pageSeo['description'] ?? ($hero['secondary_heading'] ?? null),
])

@php
    $heroWords = preg_split('/\s+/', trim((string) ($hero['main_heading'] ?? 'I BUILD DIGITAL EXPERIENCES.'))) ?: [];
    $heroLines = [];
    if (count($heroWords) >= 4) {
        $heroLines[] = implode(' ', array_slice($heroWords, 0, 2));
        $heroLines[] = $heroWords[2];
        $heroLines[] = implode(' ', array_slice($heroWords, 3));
    } else {
        $heroLines = [$hero['main_heading'] ?? 'I BUILD DIGITAL EXPERIENCES.'];
    }
@endphp

@section('content')
    <!-- HERO SECTION -->
    <section
        aria-label="Introduction"
        class="relative overflow-hidden border-b border-[#333333] bg-[#111111]"
    >
        @if (! empty($hero['background_image_url']))
            <div aria-hidden="true" class="pointer-events-none absolute inset-0">
                <img
                    src="{{ $hero['background_image_url'] }}"
                    alt=""
                    class="h-full w-full object-cover opacity-20"
                >
                <div class="absolute inset-0 bg-gradient-to-b from-[#111111]/85 via-[#111111]/75 to-[#111111]"></div>
            </div>
        @endif

        <!-- Subtle architectural vertical guides on desktop -->
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 mx-auto hidden max-w-[1440px] px-12 lg:block">
            <div class="grid h-full grid-cols-12 gap-6">
                <div class="col-span-1 border-r border-[#333333]/25"></div>
                <div class="col-span-7 border-r border-[#333333]/25"></div>
                <div class="col-span-4"></div>
            </div>
        </div>

        <div class="relative mx-auto flex min-h-[calc(100svh-4.5rem)] max-w-[1440px] flex-col justify-between px-5 pt-10 pb-12 sm:px-8 sm:pt-14 lg:px-12 lg:pt-16 lg:pb-16">
            <!-- Top Editorial Metadata Strip -->
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#333333]/80 pb-6" data-hero-fade>
                <div class="flex flex-wrap items-center gap-x-5 gap-y-2 font-mono-meta text-[11px] tracking-[0.16em] uppercase">
                    @if (! empty($profile['full_name']))
                        <span class="text-[#F5F5F0]">{{ $profile['full_name'] }}</span>
                        <span aria-hidden="true" class="text-[#333333]">/</span>
                    @endif
                    <span class="text-[#A3A3A3]">{{ $profile['title'] ?? 'Full-stack Web Developer' }}</span>
                    @if (! empty($profile['location']))
                        <span aria-hidden="true" class="hidden text-[#333333] sm:inline">/</span>
                        <span class="hidden text-[#A3A3A3]/80 sm:inline">{{ $profile['location'] }}</span>
                    @endif
                </div>

                @if (! empty($profile['availability']))
                    <div class="flex items-center gap-3 font-mono-meta text-[11px] tracking-[0.14em] uppercase text-[#A3A3A3]">
                        <span class="inline-block h-2 w-2 rounded-full bg-[#C6FF4D]" aria-hidden="true"></span>
                        <span>{{ $profile['availability'] }}</span>
                    </div>
                @endif
            </div>

            <!-- Main Oversized Asymmetric Headline (+ optional Hero Visual) -->
            <div class="my-auto py-12 lg:py-16">
                <div class="grid grid-cols-1 items-end gap-8 lg:grid-cols-12">
                    <div class="{{ ! empty($hero['visual_image_url']) ? 'lg:col-span-8' : 'lg:col-span-11' }}">
                        <h1 class="hero-display-title uppercase text-[#F5F5F0]">
                            @foreach ($heroLines as $lineIdx => $lineText)
                                <span class="hero-line-mask">
                                    @if ($lineIdx === 1 && count($heroLines) === 3)
                                        <span class="hero-line-inner flex flex-wrap items-baseline gap-x-5 sm:pl-[8%]" data-hero-line>
                                            <span class="text-stroke-ink">{{ $lineText }}</span>
                                            <span
                                                aria-hidden="true"
                                                class="hidden font-mono-meta text-xs font-normal tracking-[0.2em] uppercase text-[#C6FF4D] lg:inline-block"
                                            >
                                                // {{ strtoupper($profile['title'] ?? 'FULL-STACK WEB') }}
                                            </span>
                                        </span>
                                    @elseif ($lineIdx === count($heroLines) - 1 && str_ends_with($lineText, '.'))
                                        <span class="hero-line-inner" data-hero-line>
                                            {{ rtrim($lineText, '.') }}<span class="text-[#C6FF4D]">.</span>
                                        </span>
                                    @else
                                        <span class="hero-line-inner" data-hero-line>{{ $lineText }}</span>
                                    @endif
                                </span>
                            @endforeach
                        </h1>
                    </div>

                    @if (! empty($hero['visual_image_url']))
                        <div class="lg:col-span-4" data-hero-fade>
                            <div class="overflow-hidden border border-[#333333] bg-[#1A1A1A]">
                                <img
                                    src="{{ $hero['visual_image_url'] }}"
                                    alt="{{ $profile['full_name'] ? $profile['full_name'].' showcase visual' : 'Featured visual' }}"
                                    class="aspect-[4/5] w-full object-cover"
                                >
                            </div>
                        </div>
                    @else
                        <div aria-hidden="true" class="hidden lg:col-span-1 lg:flex lg:flex-col lg:items-end lg:gap-3" data-hero-fade>
                            <span class="h-20 w-px bg-gradient-to-b from-[#C6FF4D] to-[#333333]"></span>
                            <span class="font-mono-meta text-[10px] tracking-[0.2em] text-[#A3A3A3] [writing-mode:vertical-rl]">
                                FOLIO {{ date('Y') }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Bottom Asymmetric Action & Scroll Row -->
            <div class="grid grid-cols-1 items-end gap-8 border-t border-[#333333]/80 pt-8 lg:grid-cols-12" data-hero-fade>
                <div class="space-y-3 lg:col-span-6">
                    @if (! empty($hero['secondary_heading']))
                        <p class="text-lg font-medium leading-snug text-[#F5F5F0] sm:text-xl">
                            {{ $hero['secondary_heading'] }}
                        </p>
                    @endif

                    @if (! empty($hero['description']))
                        <p class="max-w-xl text-sm leading-relaxed text-[#A3A3A3] sm:text-base">
                            {{ $hero['description'] }}
                        </p>
                    @elseif (! empty($profile['short_intro']))
                        <p class="max-w-xl text-sm leading-relaxed text-[#A3A3A3] sm:text-base">
                            {{ $profile['short_intro'] }}
                        </p>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-4 lg:col-span-4 lg:justify-start">
                    @if (! empty($hero['primary_button_text']))
                        <a
                            href="{{ $hero['primary_button_link'] }}"
                            data-magnetic
                            data-cursor-interactive
                            class="btn-editorial btn-editorial-primary px-6 py-3.5 font-mono-meta text-xs font-semibold tracking-[0.14em] uppercase"
                        >
                            <span>{{ $hero['primary_button_text'] }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @endif

                    @if (! empty($hero['secondary_button_text']))
                        <a
                            href="{{ $hero['secondary_button_link'] }}"
                            data-magnetic
                            data-cursor-interactive
                            class="btn-editorial btn-editorial-outline px-6 py-3.5 font-mono-meta text-xs font-medium tracking-[0.14em] uppercase"
                        >
                            <span>{{ $hero['secondary_button_text'] }}</span>
                        </a>
                    @endif
                </div>

                <!-- Scroll Indicator -->
                <div class="hidden items-center justify-end gap-3 lg:col-span-2 lg:flex">
                    <a
                        href="#selected-projects"
                        data-cursor-interactive
                        class="group inline-flex items-center gap-3 font-mono-meta text-[10px] tracking-[0.2em] uppercase text-[#A3A3A3] transition-colors hover:text-[#C6FF4D]"
                    >
                        <span>Scroll</span>
                        <span class="relative block h-10 w-px overflow-hidden bg-[#333333]" aria-hidden="true">
                            <span class="scroll-indicator-bar absolute inset-x-0 top-0 h-5 bg-[#C6FF4D]"></span>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- SELECTED PROJECTS SECTION -->
    <section id="selected-projects" aria-labelledby="selected-projects-heading" class="relative py-24 sm:py-32">
        <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
            <x-section-heading
                index="01"
                kicker="Selected Work"
                :title="$pages['projects_section_title'] ?? 'SELECTED WORK.'"
                :subtitle="$pages['projects_section_description'] ?? null"
            >
                <a
                    href="{{ route('projects.index') }}"
                    data-magnetic
                    data-cursor-interactive
                    class="btn-editorial btn-editorial-outline px-5 py-3 font-mono-meta text-xs tracking-[0.14em] uppercase"
                >
                    <span>View All Projects</span>
                    <span aria-hidden="true" class="text-[#C6FF4D]">({{ str_pad((string) $publishedProjectCount, 2, '0', STR_PAD_LEFT) }})</span>
                </a>
            </x-section-heading>

            @if ($featuredProjects->isNotEmpty())
                <div class="mt-14 grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-10">
                    @foreach ($featuredProjects as $index => $project)
                        @php
                            $pattern = $index % 3;
                            $colClass = match ($pattern) {
                                0 => 'lg:col-span-12',
                                1 => 'lg:col-span-7',
                                default => 'lg:col-span-5 lg:mt-16',
                            };
                            $variant = $pattern === 0 ? 'featured-large' : 'grid';
                        @endphp

                        <div class="{{ $colClass }}">
                            <x-project-card :project="$project" :variant="$variant" />
                        </div>
                    @endforeach
                </div>
            @else
                <div class="mt-14 border border-[#333333] bg-[#1A1A1A] p-10 sm:p-14" data-reveal>
                    <p class="font-mono-meta text-[11px] tracking-[0.18em] uppercase text-[#C6FF4D]">00 / Selected Work</p>
                    <p class="mt-4 max-w-2xl font-display text-2xl font-semibold tracking-tight text-[#F5F5F0] sm:text-3xl">
                        Featured projects are being curated.
                    </p>
                    @if ($publishedProjectCount > 0)
                        <div class="mt-6">
                            <a href="{{ route('projects.index') }}" data-cursor-interactive class="btn-editorial btn-editorial-outline px-5 py-2.5 font-mono-meta text-xs uppercase">
                                <span>Browse Archive</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>

    <!-- ABOUT PREVIEW SECTION (Rendered when visible and populated) -->
    @if ($about['is_visible'] && ($about['has_content'] || ! empty($profile['profile_image_url'])))
        <section aria-labelledby="about-preview-heading" class="relative border-y border-[#333333] bg-[#1A1A1A] py-24 sm:py-32">
            <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
                <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-16">
                    <div class="flex flex-col justify-between lg:col-span-4" data-reveal>
                        <div>
                            <div class="flex items-center gap-3 font-mono-meta text-[11px] tracking-[0.18em] uppercase">
                                <span class="text-[#C6FF4D]">02</span>
                                <span aria-hidden="true" class="h-px w-8 bg-[#333333]"></span>
                                <span class="text-[#A3A3A3]">{{ $pages['nav_about_label'] ?? 'About' }}</span>
                            </div>

                            @if (! empty($profile['profile_image_url']))
                                <div class="mt-6 overflow-hidden border border-[#333333] bg-[#111111]">
                                    <img
                                        src="{{ $profile['profile_image_url'] }}"
                                        alt="{{ $profile['full_name'] ?? 'Profile image' }}"
                                        loading="lazy"
                                        class="aspect-[4/5] w-full object-cover"
                                    >
                                </div>
                            @endif

                            @if (! empty($profile['full_name']) || ! empty($profile['location']))
                                <p class="mt-6 font-mono-meta text-xs leading-relaxed text-[#A3A3A3]">
                                    @if (! empty($profile['full_name']))
                                        <span class="text-[#F5F5F0]">{{ $profile['full_name'] }}</span><br>
                                    @endif
                                    {{ $profile['title'] ?? 'Full-stack Web Developer' }}
                                    @if (! empty($profile['location']))
                                        <br>{{ $profile['location'] }}
                                    @endif
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="lg:col-span-8" data-reveal>
                        <h2 id="about-preview-heading" class="section-display-title text-[#F5F5F0]">
                            {{ $about['preview_heading'] }}
                        </h2>

                        @if (! empty($about['preview_copy']))
                            <p class="mt-8 max-w-2xl text-lg leading-relaxed text-[#F5F5F0]/85 sm:text-xl">
                                {{ $about['preview_copy'] }}
                            </p>
                        @endif

                        <div class="mt-10 flex flex-wrap items-center gap-4">
                            <a
                                href="{{ route('about') }}"
                                data-magnetic
                                data-cursor-interactive
                                class="btn-editorial btn-editorial-outline px-6 py-3.5 font-mono-meta text-xs tracking-[0.14em] uppercase"
                            >
                                <span>More About Me</span>
                                <span aria-hidden="true" class="text-[#C6FF4D]">&rarr;</span>
                            </a>

                            @if (! empty($profile['resume_download_url']))
                                <a
                                    href="{{ $profile['resume_download_url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    data-cursor-interactive
                                    class="font-mono-meta text-xs tracking-[0.14em] uppercase text-[#A3A3A3] transition-colors hover:text-[#C6FF4D]"
                                >
                                    Resume &nearr;
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- SKILLS SECTION (Rendered dynamically when active skills exist in DB) -->
    @if (count($skills) > 0)
        <section aria-labelledby="skills-heading" class="relative py-24 sm:py-32">
            <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
                <x-section-heading
                    index="03"
                    kicker="Skills & Technologies"
                    :title="$pages['skills_section_title'] ?? 'TECHNOLOGIES.'"
                    :subtitle="$pages['skills_section_description'] ?? null"
                />

                <div class="mt-12 divide-y divide-[#333333] border-b border-[#333333]">
                    @foreach ($skills as $group)
                        <div
                            data-reveal
                            class="group grid grid-cols-1 gap-6 py-10 transition-colors duration-300 hover:bg-[#1A1A1A]/50 lg:grid-cols-12 lg:items-start lg:px-4"
                        >
                            <div class="lg:col-span-4">
                                <div class="flex items-baseline gap-4">
                                    <span class="font-mono-meta text-xs tracking-[0.16em] text-[#C6FF4D]">{{ $group['code'] }}</span>
                                    <h3 class="font-display text-2xl font-semibold tracking-tight text-[#F5F5F0] sm:text-3xl">
                                        {{ $group['category'] }}
                                    </h3>
                                </div>
                                @if (! empty($group['summary']))
                                    <p class="mt-3 max-w-xs text-sm leading-relaxed text-[#A3A3A3]">
                                        {{ $group['summary'] }}
                                    </p>
                                @endif
                            </div>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:col-span-8">
                                @foreach ($group['items'] as $item)
                                    <div class="flex flex-col justify-between border border-[#333333] bg-[#111111]/90 p-5 transition-colors duration-300 hover:border-[#C6FF4D]/60">
                                        <div class="flex items-center justify-between gap-3">
                                            <span class="font-display text-lg font-medium text-[#F5F5F0]">
                                                {{ $item['name'] }}
                                            </span>
                                            <span aria-hidden="true" class="h-1.5 w-1.5 bg-[#333333] transition-colors group-hover:bg-[#C6FF4D]"></span>
                                        </div>
                                        @if (! empty($item['note']))
                                            <p class="mt-2 font-mono-meta text-[11px] leading-relaxed text-[#A3A3A3]">
                                                {{ $item['note'] }}
                                            </p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- CONTACT CTA SECTION -->
    <section aria-labelledby="contact-cta-heading" class="relative overflow-hidden border-t border-[#333333] bg-[#1A1A1A] py-24 sm:py-36">
        <div aria-hidden="true" class="editorial-grid-bg pointer-events-none absolute inset-0 opacity-60"></div>

        <div class="relative mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:items-end" data-reveal>
                <div class="lg:col-span-8">
                    <div class="flex items-center gap-3 font-mono-meta text-[11px] tracking-[0.18em] uppercase">
                        <span class="text-[#C6FF4D]">04</span>
                        <span aria-hidden="true" class="h-px w-8 bg-[#333333]"></span>
                        <span class="text-[#A3A3A3]">Start a Conversation</span>
                    </div>

                    <h2 id="contact-cta-heading" class="page-display-title mt-6 uppercase text-[#F5F5F0]">
                        {{ $pages['contact_cta_heading'] ?? "HAVE AN IDEA? LET'S BUILD SOMETHING." }}
                    </h2>

                    @if (! empty($pages['contact_cta_description']))
                        <p class="mt-6 max-w-2xl text-base leading-relaxed text-[#A3A3A3] sm:text-lg">
                            {{ $pages['contact_cta_description'] }}
                        </p>
                    @endif
                </div>

                <div class="flex flex-col gap-6 lg:col-span-4 lg:items-end">
                    <a
                        href="{{ route('contact.create') }}"
                        data-magnetic
                        data-cursor-interactive
                        class="btn-editorial btn-editorial-primary w-full px-8 py-4 font-mono-meta text-xs font-semibold tracking-[0.16em] uppercase sm:w-auto"
                    >
                        <span>{{ $pages['contact_cta_button_text'] ?? 'Get in Touch' }}</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>

                    @if (! empty($profile['public_email']))
                        <div class="w-full border border-[#333333] bg-[#111111]/90 p-5 lg:max-w-sm">
                            <p class="font-mono-meta text-[10px] tracking-[0.18em] uppercase text-[#A3A3A3]">Direct Email</p>
                            <a
                                href="mailto:{{ $profile['public_email'] }}"
                                data-cursor-interactive
                                class="mt-2 block break-all font-display text-base font-medium text-[#F5F5F0] transition-colors hover:text-[#C6FF4D]"
                            >
                                {{ $profile['public_email'] }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
