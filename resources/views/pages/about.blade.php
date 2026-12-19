@extends('layouts.app', [
    'title' => $pageSeo['title'] ?? ($pages['nav_about_label'] ?? 'About'),
    'description' => $pageSeo['description'] ?? ($about['preview_copy'] ?? null),
])

@section('content')
    <!-- PAGE HEADER & INTRODUCTION -->
    <section aria-labelledby="about-hero-heading" class="border-b border-[#333333] bg-[#111111] pt-14 pb-20 sm:pt-20 sm:pb-28">
        <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#333333] pb-6 font-mono-meta text-[11px] tracking-[0.18em] uppercase" data-hero-fade>
                <span class="text-[#C6FF4D]">01 / INTRODUCTION</span>
                <span class="text-[#A3A3A3]">
                    @if (! empty($profile['full_name']))
                        {{ $profile['full_name'] }} &mdash;
                    @endif
                    {{ $profile['title'] ?? 'Full-stack Web Developer' }}
                </span>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-12 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <h1 id="about-hero-heading" class="page-display-title text-[#F5F5F0]" data-hero-line>
                        {{ $about['heading'] ?? 'ABOUT ME.' }}
                    </h1>
                </div>

                <div class="flex flex-col justify-end lg:col-span-4" data-hero-fade>
                    <dl class="space-y-4 border-l border-[#333333] pl-6 font-mono-meta text-xs">
                        <div>
                            <dt class="uppercase tracking-[0.16em] text-[#A3A3A3]">Role</dt>
                            <dd class="mt-1 text-[#F5F5F0]">{{ $profile['title'] ?? 'Full-stack Web Developer' }}</dd>
                        </div>

                        @if (! empty($profile['location']))
                            <div>
                                <dt class="uppercase tracking-[0.16em] text-[#A3A3A3]">Location</dt>
                                <dd class="mt-1 text-[#F5F5F0]">{{ $profile['location'] }}</dd>
                            </div>
                        @endif

                        @if (! empty($profile['availability']))
                            <div>
                                <dt class="uppercase tracking-[0.16em] text-[#A3A3A3]">Availability</dt>
                                <dd class="mt-1 text-[#C6FF4D]">{{ $profile['availability'] }}</dd>
                            </div>
                        @endif

                        @if (! empty($profile['resume_download_url']))
                            <div class="pt-2">
                                <a
                                    href="{{ $profile['resume_download_url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    data-cursor-interactive
                                    class="inline-flex items-center gap-1.5 text-[#C6FF4D] hover:underline"
                                >
                                    <span>View Resume</span>
                                    <span aria-hidden="true">&nearr;</span>
                                </a>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>

            @php
                $displayImage = $about['image_url'] ?? ($profile['profile_image_url'] ?? null);
            @endphp

            @if (count($about['introduction_paragraphs']) > 0 || $displayImage)
                <div class="mt-16 grid grid-cols-1 gap-10 border-t border-[#333333] pt-12 lg:grid-cols-12" data-reveal>
                    <div class="lg:col-span-4">
                        @if ($displayImage)
                            <div class="overflow-hidden border border-[#333333] bg-[#1A1A1A]">
                                <img
                                    src="{{ $displayImage }}"
                                    alt="{{ $profile['full_name'] ?? 'About portrait' }}"
                                    class="aspect-[4/5] w-full object-cover"
                                >
                            </div>
                        @else
                            <p class="font-mono-meta text-xs tracking-[0.16em] uppercase text-[#A3A3A3]">Perspective</p>
                        @endif
                    </div>

                    @if (count($about['introduction_paragraphs']) > 0)
                        <div class="space-y-6 lg:col-span-8">
                            @foreach ($about['introduction_paragraphs'] as $paragraph)
                                <p class="max-w-3xl text-lg leading-relaxed text-[#F5F5F0]/88 sm:text-xl">
                                    {{ $paragraph }}
                                </p>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>

    <!-- SECTION 2: WHAT I DO -->
    @if (count($about['what_i_do']) > 0)
        <section aria-labelledby="what-i-do-heading" class="border-b border-[#333333] bg-[#1A1A1A] py-24 sm:py-32">
            <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
                <x-section-heading
                    index="02"
                    kicker="What I Do"
                    title="FOCUS AREAS."
                />

                <div class="mt-14 grid grid-cols-1 gap-8 lg:grid-cols-3">
                    @foreach ($about['what_i_do'] as $idx => $pillar)
                        <article
                            data-reveal
                            class="flex flex-col justify-between border border-[#333333] bg-[#111111] p-8 transition-colors duration-300 hover:border-[#C6FF4D]/50"
                        >
                            <div>
                                <span class="font-mono-meta text-xs tracking-[0.18em] text-[#C6FF4D]">
                                    {{ $pillar['index'] ?? str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <h3 class="mt-6 font-display text-2xl font-semibold tracking-tight text-[#F5F5F0]">
                                    {{ $pillar['title'] }}
                                </h3>
                                @if (! empty($pillar['summary']))
                                    <p class="mt-4 text-sm leading-relaxed text-[#A3A3A3] sm:text-base">
                                        {{ $pillar['summary'] }}
                                    </p>
                                @endif
                            </div>

                            <div aria-hidden="true" class="mt-10 h-px w-full bg-[#333333]"></div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- SECTION 3: TECHNOLOGIES I WORK WITH -->
    @if (count($skills) > 0)
        <section aria-labelledby="about-tech-heading" class="border-b border-[#333333] bg-[#111111] py-24 sm:py-32">
            <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
                <x-section-heading
                    index="03"
                    kicker="Technologies I Work With"
                    :title="$pages['skills_section_title'] ?? 'TECHNOLOGIES.'"
                    :subtitle="$pages['skills_section_description'] ?? null"
                />

                <div class="mt-14 grid grid-cols-1 gap-8 md:grid-cols-2">
                    @foreach ($skills as $group)
                        <div data-reveal class="border border-[#333333] bg-[#1A1A1A]/60 p-8">
                            <div class="flex items-baseline justify-between border-b border-[#333333] pb-4">
                                <h3 class="font-display text-2xl font-semibold text-[#F5F5F0]">{{ $group['category'] }}</h3>
                                <span class="font-mono-meta text-xs text-[#C6FF4D]">{{ $group['code'] }}</span>
                            </div>

                            @if (! empty($group['summary']))
                                <p class="mt-4 text-sm text-[#A3A3A3]">{{ $group['summary'] }}</p>
                            @endif

                            <ul class="mt-6 divide-y divide-[#333333]/80 border-t border-[#333333]/80">
                                @foreach ($group['items'] as $item)
                                    <li class="flex flex-col justify-between gap-1 py-3.5 sm:flex-row sm:items-baseline sm:gap-4">
                                        <span class="font-display text-base font-medium text-[#F5F5F0]">{{ $item['name'] }}</span>
                                        @if (! empty($item['note']))
                                            <span class="font-mono-meta text-[11px] text-[#A3A3A3]">{{ $item['note'] }}</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- SECTION 4: MY DEVELOPMENT APPROACH -->
    @if (count($about['approach']) > 0)
        <section aria-labelledby="approach-heading" class="border-b border-[#333333] bg-[#1A1A1A] py-24 sm:py-32">
            <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
                <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
                    <div class="lg:col-span-4" data-reveal>
                        <div class="flex items-center gap-3 font-mono-meta text-[11px] tracking-[0.18em] uppercase">
                            <span class="text-[#C6FF4D]">04</span>
                            <span aria-hidden="true" class="h-px w-8 bg-[#333333]"></span>
                            <span class="text-[#A3A3A3]">Development Approach</span>
                        </div>
                        <h2 id="approach-heading" class="section-display-title mt-5 text-[#F5F5F0]">
                            HOW I BUILD.
                        </h2>
                    </div>

                    <div class="divide-y divide-[#333333] border-y border-[#333333] lg:col-span-8">
                        @foreach ($about['approach'] as $idx => $principle)
                            <div data-reveal class="grid grid-cols-1 gap-4 py-8 sm:grid-cols-12 sm:items-baseline">
                                <span class="font-mono-meta text-xs text-[#C6FF4D] sm:col-span-2">
                                    {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <h3 class="font-display text-xl font-semibold text-[#F5F5F0] sm:col-span-4">
                                    {{ $principle['label'] }}
                                </h3>
                                @if (! empty($principle['description']))
                                    <p class="text-sm leading-relaxed text-[#A3A3A3] sm:col-span-6 sm:text-base">
                                        {{ $principle['description'] }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- SECTION 5: PERSONAL GOALS & NEXT CTA -->
    <section aria-labelledby="goals-heading" class="bg-[#111111] py-24 sm:py-32">
        <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:items-end" data-reveal>
                @if (count($about['goals']) > 0)
                    <div class="lg:col-span-7">
                        <div class="flex items-center gap-3 font-mono-meta text-[11px] tracking-[0.18em] uppercase">
                            <span class="text-[#C6FF4D]">05</span>
                            <span aria-hidden="true" class="h-px w-8 bg-[#333333]"></span>
                            <span class="text-[#A3A3A3]">Personal Goals</span>
                        </div>

                        <h2 id="goals-heading" class="section-display-title mt-5 text-[#F5F5F0]">
                            WHERE I AM HEADED.
                        </h2>

                        <ul class="mt-8 space-y-5 border-t border-[#333333] pt-8">
                            @foreach ($about['goals'] as $idx => $goal)
                                <li class="flex items-start gap-4">
                                    <span class="mt-1 font-mono-meta text-xs text-[#C6FF4D]">
                                        {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <span class="text-base leading-relaxed text-[#F5F5F0]/88 sm:text-lg">
                                        {{ $goal }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="flex flex-col gap-4 border border-[#333333] bg-[#1A1A1A] p-8 {{ count($about['goals']) > 0 ? 'lg:col-span-5' : 'lg:col-span-12' }}">
                    <p class="font-mono-meta text-[11px] tracking-[0.18em] uppercase text-[#C6FF4D]">Explore</p>
                    <p class="font-display text-2xl font-semibold text-[#F5F5F0]">
                        Browse published work or start a conversation.
                    </p>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a
                            href="{{ route('projects.index') }}"
                            data-magnetic
                            data-cursor-interactive
                            class="btn-editorial btn-editorial-primary px-5 py-3 font-mono-meta text-xs font-semibold tracking-[0.14em] uppercase"
                        >
                            <span>View Projects</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a
                            href="{{ route('contact.create') }}"
                            data-magnetic
                            data-cursor-interactive
                            class="btn-editorial btn-editorial-outline px-5 py-3 font-mono-meta text-xs tracking-[0.14em] uppercase"
                        >
                            <span>Contact</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
