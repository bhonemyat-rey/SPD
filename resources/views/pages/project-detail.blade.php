@extends('layouts.app', [
    'title' => $project['title'],
    'description' => $project['short_description'] !== '' ? $project['short_description'] : $project['title'].' — web development project case study.',
    'ogType' => 'article',
    'ogImage' => $project['thumbnail_exists'] ? ($project['thumbnail_url'] ?? null) : null,
])

@section('content')
    @if ($isAdminPreview ?? false)
        <div class="border-b border-[#C6FF4D]/60 bg-[#C6FF4D]/10">
            <div class="mx-auto flex max-w-[1440px] flex-wrap items-center justify-between gap-4 px-5 py-3 font-mono-meta text-xs sm:px-8 lg:px-12">
                <span class="text-[#C6FF4D]">
                    ADMIN PREVIEW MODE &mdash; Status: {{ $project['published'] ? 'Published' : 'Draft (Hidden from public)' }}
                </span>
                @isset($previewProjectModel)
                    <a href="{{ route('admin.projects.edit', $previewProjectModel) }}" class="text-[#F5F5F0] underline hover:text-[#C6FF4D]">
                        Back to Editor &rarr;
                    </a>
                @endisset
            </div>
        </div>
    @endif

    <article class="bg-[#111111]">
        <!-- Top Breadcrumb & Project Header -->
        <section class="border-b border-[#333333] pt-12 pb-16 sm:pt-16 sm:pb-24">
            <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#333333] pb-6 font-mono-meta text-[11px] tracking-[0.16em] uppercase" data-hero-fade>
                    <a
                        href="{{ route('projects.index') }}"
                        data-cursor-interactive
                        class="inline-flex items-center gap-2 text-[#A3A3A3] transition-colors hover:text-[#C6FF4D]"
                    >
                        <span aria-hidden="true">&larr;</span>
                        <span>Back to Projects</span>
                    </a>

                    <span class="text-[#C6FF4D]">
                        {{ $project['display_number'] }} / {{ $project['category'] }}
                    </span>
                </div>

                <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:items-end">
                    <div class="lg:col-span-8">
                        <h1 class="page-display-title text-[#F5F5F0]" data-hero-line>
                            {{ $project['title'] }}
                        </h1>

                        @if ($project['short_description'] !== '')
                            <p class="mt-6 max-w-2xl text-lg leading-relaxed text-[#A3A3A3] sm:text-xl" data-hero-fade>
                                {{ $project['short_description'] }}
                            </p>
                        @endif
                    </div>

                    <!-- Conditional Action Links (rendered ONLY when real URLs exist) -->
                    <div class="flex flex-wrap gap-3 lg:col-span-4 lg:justify-end" data-hero-fade>
                        @if ($project['live_url'])
                            <a
                                href="{{ $project['live_url'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                data-magnetic
                                data-cursor-interactive
                                class="btn-editorial btn-editorial-primary px-6 py-3.5 font-mono-meta text-xs font-semibold tracking-[0.14em] uppercase"
                            >
                                <span>Visit Live Website</span>
                                <span aria-hidden="true">&nearr;</span>
                            </a>
                        @endif

                        @if ($project['github_url'])
                            <a
                                href="{{ $project['github_url'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                data-magnetic
                                data-cursor-interactive
                                class="btn-editorial btn-editorial-outline px-6 py-3.5 font-mono-meta text-xs tracking-[0.14em] uppercase"
                            >
                                <span>View Source Code</span>
                                <span aria-hidden="true">&nearr;</span>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Project Metadata Rail -->
                <dl class="mt-14 grid grid-cols-1 gap-6 border-t border-[#333333] pt-8 sm:grid-cols-2 lg:grid-cols-4" data-reveal>
                    <div>
                        <dt class="font-mono-meta text-[10px] tracking-[0.18em] uppercase text-[#A3A3A3]">Category</dt>
                        <dd class="mt-2 font-display text-base font-medium text-[#F5F5F0]">{{ $project['category'] }}</dd>
                    </div>

                    @if ($project['year'])
                        <div>
                            <dt class="font-mono-meta text-[10px] tracking-[0.18em] uppercase text-[#A3A3A3]">Year</dt>
                            <dd class="mt-2 font-display text-base font-medium text-[#F5F5F0]">{{ $project['year'] }}</dd>
                        </div>
                    @endif

                    @if ($project['role'])
                        <div>
                            <dt class="font-mono-meta text-[10px] tracking-[0.18em] uppercase text-[#A3A3A3]">Role</dt>
                            <dd class="mt-2 font-display text-base font-medium text-[#F5F5F0]">{{ $project['role'] }}</dd>
                        </div>
                    @endif

                    @if (count($project['technologies']) > 0)
                        <div>
                            <dt class="font-mono-meta text-[10px] tracking-[0.18em] uppercase text-[#A3A3A3]">Stack</dt>
                            <dd class="mt-2 flex flex-wrap gap-1.5">
                                @foreach ($project['technologies'] as $tech)
                                    <span class="border border-[#333333] bg-[#1A1A1A] px-2 py-0.5 font-mono-meta text-[11px] text-[#F5F5F0]">
                                        {{ $tech }}
                                    </span>
                                @endforeach
                            </dd>
                        </div>
                    @endif
                </dl>
            </div>
        </section>

        <!-- Primary Hero Visual -->
        <section aria-label="Project preview" class="border-b border-[#333333] bg-[#1A1A1A] py-12 sm:py-16">
            <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12" data-reveal>
                @if ($project['thumbnail_exists'] && ! empty($project['thumbnail_url']))
                    <div class="overflow-hidden border border-[#333333] bg-[#111111]">
                        <img
                            src="{{ $project['thumbnail_url'] }}"
                            alt="{{ $project['title'] }} main preview"
                            class="max-h-[760px] w-full object-cover"
                        >
                    </div>
                @else
                    <x-placeholder-frame
                        :label="$project['title'].' — Primary Preview'"
                        :path="$project['thumbnail']"
                        :index="$project['display_number']"
                        aspect="aspect-[16/9]"
                    />
                @endif
            </div>
        </section>

        <!-- Project Overview & Key Features -->
        <section aria-labelledby="project-overview-heading" class="border-b border-[#333333] py-20 sm:py-28">
            <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
                <div class="grid grid-cols-1 gap-14 lg:grid-cols-12">
                    <!-- Overview narrative -->
                    <div class="space-y-10 lg:col-span-7" data-reveal>
                        <div>
                            <p class="font-mono-meta text-[11px] tracking-[0.18em] uppercase text-[#C6FF4D]">01 / Project Overview</p>
                            <h2 id="project-overview-heading" class="section-display-title mt-4 text-[#F5F5F0]">
                                CONTEXT &amp; CONTRIBUTION.
                            </h2>
                            @if ($project['description'] !== '')
                                <p class="mt-6 text-base leading-relaxed text-[#F5F5F0]/88 sm:text-lg">
                                    {{ $project['description'] }}
                                </p>
                            @endif
                        </div>

                        @if ($project['problem'] || $project['purpose'] || $project['contribution'])
                            <div class="space-y-8 border-t border-[#333333] pt-8">
                                @if ($project['problem'])
                                    <div>
                                        <h3 class="font-mono-meta text-xs tracking-[0.16em] uppercase text-[#C6FF4D]">Problem Addressed</h3>
                                        <p class="mt-3 text-sm leading-relaxed text-[#A3A3A3] sm:text-base">{{ $project['problem'] }}</p>
                                    </div>
                                @endif

                                @if ($project['purpose'])
                                    <div>
                                        <h3 class="font-mono-meta text-xs tracking-[0.16em] uppercase text-[#C6FF4D]">Main Purpose</h3>
                                        <p class="mt-3 text-sm leading-relaxed text-[#A3A3A3] sm:text-base">{{ $project['purpose'] }}</p>
                                    </div>
                                @endif

                                @if ($project['contribution'])
                                    <div>
                                        <h3 class="font-mono-meta text-xs tracking-[0.16em] uppercase text-[#C6FF4D]">My Contribution</h3>
                                        <p class="mt-3 text-sm leading-relaxed text-[#A3A3A3] sm:text-base">{{ $project['contribution'] }}</p>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- Features column -->
                    <div class="lg:col-span-5" data-reveal>
                        @if (count($project['features']) > 0)
                            <div class="border border-[#333333] bg-[#1A1A1A] p-8 sm:p-10">
                                <p class="font-mono-meta text-[11px] tracking-[0.18em] uppercase text-[#C6FF4D]">02 / Key Features</p>
                                <ul class="mt-6 divide-y divide-[#333333]">
                                    @foreach ($project['features'] as $idx => $feature)
                                        <li class="flex items-start gap-4 py-4 first:pt-0 last:pb-0">
                                            <span class="mt-0.5 font-mono-meta text-xs text-[#C6FF4D]">
                                                {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                            </span>
                                            <span class="text-sm leading-relaxed text-[#F5F5F0]/90 sm:text-base">
                                                {{ $feature }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <!-- Screenshots Gallery -->
        @if (count($project['gallery']) > 0)
            <section aria-labelledby="project-gallery-heading" class="border-b border-[#333333] bg-[#1A1A1A]/60 py-20 sm:py-28">
                <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
                    <x-section-heading
                        index="03"
                        kicker="Visual Walkthrough"
                        title="SCREENSHOTS."
                    />

                    <div class="mt-12 grid grid-cols-1 gap-8 lg:grid-cols-12">
                        @foreach ($project['gallery'] as $idx => $shot)
                            @php
                                $spanClass = $idx === 0 ? 'lg:col-span-12' : 'lg:col-span-6';
                            @endphp
                            <figure class="{{ $spanClass }}" data-reveal>
                                @if ($shot['exists'] && ! empty($shot['url']))
                                    <button
                                        type="button"
                                        data-lightbox-trigger
                                        data-lightbox-src="{{ $shot['url'] }}"
                                        data-lightbox-alt="{{ $shot['alt'] }}"
                                        data-lightbox-caption="{{ $shot['caption'] ?? '' }}"
                                        data-cursor-interactive
                                        class="group relative block w-full overflow-hidden border border-[#333333] bg-[#111111] text-left focus-visible:outline-2 focus-visible:outline-[#C6FF4D]"
                                    >
                                        <img
                                            src="{{ $shot['url'] }}"
                                            alt="{{ $shot['alt'] }}"
                                            loading="lazy"
                                            decoding="async"
                                            class="w-full object-cover transition-transform duration-700 group-hover:scale-[1.02]"
                                        >
                                        <span class="absolute right-4 bottom-4 border border-[#333333] bg-[#111111]/90 px-3 py-1 font-mono-meta text-[10px] tracking-[0.16em] uppercase text-[#C6FF4D]">
                                            Enlarge &plus;
                                        </span>
                                    </button>
                                @else
                                    <x-placeholder-frame
                                        :label="$shot['caption'] ?? ($project['title'].' — Screen '.($idx + 1))"
                                        :path="$shot['path']"
                                        :index="str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT)"
                                        aspect="aspect-[16/10]"
                                    />
                                @endif

                                @if ($shot['caption'])
                                    <figcaption class="mt-3 font-mono-meta text-xs text-[#A3A3A3]">
                                        {{ $shot['caption'] }}
                                    </figcaption>
                                @endif
                            </figure>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- Previous / Next Project Navigation -->
        @if ($previousProject || $nextProject)
            <nav aria-label="Project pagination" class="bg-[#111111]">
                <div class="mx-auto grid max-w-[1440px] grid-cols-1 divide-y divide-[#333333] px-5 sm:px-8 md:grid-cols-2 md:divide-x md:divide-y-0 lg:px-12">
                    <div class="py-12 md:pr-10">
                        @if ($previousProject)
                            <a
                                href="{{ route('projects.show', ['slug' => $previousProject['slug']]) }}"
                                data-cursor-interactive
                                class="group block"
                            >
                                <span class="font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                                    &larr; Previous Project
                                </span>
                                <p class="mt-3 font-display text-2xl font-semibold text-[#F5F5F0] transition-colors group-hover:text-[#C6FF4D] sm:text-3xl">
                                    {{ $previousProject['title'] }}
                                </p>
                            </a>
                        @endif
                    </div>

                    <div class="py-12 md:pl-10 md:text-right">
                        @if ($nextProject)
                            <a
                                href="{{ route('projects.show', ['slug' => $nextProject['slug']]) }}"
                                data-cursor-interactive
                                class="group block"
                            >
                                <span class="font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                                    Next Project &rarr;
                                </span>
                                <p class="mt-3 font-display text-2xl font-semibold text-[#F5F5F0] transition-colors group-hover:text-[#C6FF4D] sm:text-3xl">
                                    {{ $nextProject['title'] }}
                                </p>
                            </a>
                        @endif
                    </div>
                </div>
            </nav>
        @endif
    </article>

    <!-- Accessible Lightbox Modal for Enlarging Real Screenshots -->
    <div
        id="project-lightbox"
        data-lightbox-modal
        role="dialog"
        aria-modal="true"
        aria-label="Enlarged project screenshot"
        aria-hidden="true"
        class="fixed inset-0 z-[95] hidden items-center justify-center bg-[#111111]/95 p-5 backdrop-blur-md sm:p-10"
    >
        <div class="relative max-h-[90vh] w-full max-w-6xl">
            <div class="mb-4 flex items-center justify-between gap-4">
                <p data-lightbox-caption-target class="font-mono-meta text-xs text-[#A3A3A3]"></p>
                <button
                    type="button"
                    data-lightbox-close
                    class="border border-[#333333] bg-[#1A1A1A] px-4 py-2 font-mono-meta text-xs tracking-[0.16em] uppercase text-[#F5F5F0] transition-colors hover:border-[#C6FF4D] hover:text-[#C6FF4D]"
                >
                    Close [ESC]
                </button>
            </div>
            <div class="overflow-hidden border border-[#333333] bg-[#1A1A1A]">
                <img data-lightbox-image src="" alt="" class="max-h-[78vh] w-full object-contain">
            </div>
        </div>
    </div>
@endsection
