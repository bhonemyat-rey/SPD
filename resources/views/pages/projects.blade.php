@extends('layouts.app', [
    'title' => $pageSeo['title'] ?? ($pages['nav_work_label'] ?? 'Projects'),
    'description' => $pageSeo['description'] ?? ($pages['projects_section_description'] ?? null),
])

@section('content')
    <section aria-labelledby="projects-page-heading" class="border-b border-[#333333] bg-[#111111] pt-14 pb-24 sm:pt-20 sm:pb-32">
        <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
            <!-- Header -->
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#333333] pb-6 font-mono-meta text-[11px] tracking-[0.18em] uppercase" data-hero-fade>
                <span class="text-[#C6FF4D]">WORK / ARCHIVE</span>
                <span class="text-[#A3A3A3]" data-project-count-label>
                    {{ $filteredProjects->count() }} {{ $filteredProjects->count() === 1 ? 'Published Project' : 'Published Projects' }}
                </span>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-8">
                    <h1 id="projects-page-heading" class="page-display-title uppercase text-[#F5F5F0]" data-hero-line>
                        {{ $pages['projects_section_title'] ?? 'SELECTED PROJECTS.' }}
                    </h1>
                </div>
                @if (! empty($pages['projects_section_description']))
                    <div class="lg:col-span-4" data-hero-fade>
                        <p class="text-sm leading-relaxed text-[#A3A3A3] sm:text-base">
                            {{ $pages['projects_section_description'] }}
                        </p>
                    </div>
                @endif
            </div>

            <!-- Interactive Category Filter Bar (Works with JS and server-side query params) -->
            <div
                class="mt-14 border-y border-[#333333] py-5"
                data-project-filter-bar
                data-active-category="{{ $activeCategory }}"
            >
                <div class="flex flex-wrap items-center gap-2.5" role="navigation" aria-label="Filter projects by category">
                    @php
                        $allCategories = array_merge(['All'], $categories);
                    @endphp

                    @foreach ($allCategories as $category)
                        @php
                            $isActive = strcasecmp($activeCategory, $category) === 0;
                            $count = $categoryCounts[$category] ?? 0;
                            $filterUrl = $category === 'All'
                                ? route('projects.index')
                                : route('projects.index', ['category' => $category]);
                        @endphp

                        <a
                            href="{{ $filterUrl }}"
                            data-filter-button
                            data-filter-value="{{ $category }}"
                            data-cursor-interactive
                            aria-current="{{ $isActive ? 'true' : 'false' }}"
                            class="inline-flex items-center gap-2 border px-4 py-2 font-mono-meta text-[11px] tracking-[0.14em] uppercase transition-colors {{ $isActive ? 'border-[#C6FF4D] bg-[#C6FF4D] font-semibold text-[#111111]' : 'border-[#333333] bg-[#1A1A1A] text-[#A3A3A3] hover:border-[#F5F5F0]/50 hover:text-[#F5F5F0]' }}"
                        >
                            <span>{{ $category }}</span>
                            <span class="{{ $isActive ? 'text-[#111111]/80' : 'text-[#A3A3A3]/70' }}">
                                {{ str_pad((string) $count, 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Project Gallery Grid -->
            <div class="mt-14">
                @if ($projects->isNotEmpty())
                    <div
                        data-projects-grid
                        class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:gap-10"
                    >
                        @foreach ($projects as $project)
                            @php
                                $isVisibleInitially = $activeCategory === 'All' || strcasecmp($project['category'], $activeCategory) === 0;
                            @endphp
                            <x-project-card
                                :project="$project"
                                class="{{ $isVisibleInitially ? '' : 'hidden' }}"
                            />
                        @endforeach
                    </div>
                @endif

                <!-- Graceful Neutral Empty State -->
                <div
                    data-projects-empty
                    class="{{ $filteredProjects->isEmpty() ? '' : 'hidden' }} border border-[#333333] bg-[#1A1A1A] p-10 sm:p-14"
                >
                    <p class="font-mono-meta text-[11px] tracking-[0.18em] uppercase text-[#C6FF4D]">
                        <span data-empty-category-badge>
                            {{ $activeCategory === 'All' ? '00 / Archive' : '00 / '.$activeCategory }}
                        </span>
                    </p>

                    <h2 class="mt-4 font-display text-2xl font-semibold tracking-tight text-[#F5F5F0] sm:text-4xl" data-empty-heading>
                        @if ($projects->isEmpty())
                            Published projects will appear here.
                        @else
                            No published projects in "{{ $activeCategory }}" yet.
                        @endif
                    </h2>

                    <p class="mt-4 max-w-xl text-sm leading-relaxed text-[#A3A3A3] sm:text-base" data-empty-body>
                        @if ($projects->isEmpty())
                            New case studies and web projects are being added soon.
                        @else
                            There are currently no published entries in this category. Select another category or view all published projects.
                        @endif
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        @if ($projects->isNotEmpty())
                            <a
                                href="{{ route('projects.index') }}"
                                data-reset-filter
                                data-cursor-interactive
                                class="btn-editorial btn-editorial-primary px-5 py-3 font-mono-meta text-xs font-semibold tracking-[0.14em] uppercase"
                            >
                                <span>Show All Projects</span>
                            </a>
                        @endif

                        <a
                            href="{{ route('contact.create') }}"
                            data-cursor-interactive
                            class="btn-editorial btn-editorial-outline px-5 py-3 font-mono-meta text-xs tracking-[0.14em] uppercase"
                        >
                            <span>Get in Touch</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
