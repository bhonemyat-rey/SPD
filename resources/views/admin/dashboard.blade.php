@extends('layouts.admin', [
    'title' => 'Overview',
    'kicker' => 'Dashboard / Overview',
    'heading' => 'Portfolio Control Center',
])

@section('header-actions')
    <a
        href="{{ route('admin.projects.create') }}"
        class="btn-editorial btn-editorial-primary px-5 py-2.5 font-mono-meta text-xs font-semibold tracking-[0.14em] uppercase"
    >
        <span>+ Add Project</span>
    </a>
@endsection

@section('content')
    <!-- Portfolio Setup Checklist -->
    <section class="mb-8 border border-[#333333] bg-[#1A1A1A] p-6 sm:p-8">
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-[#333333] pb-5">
            <div>
                <p class="font-mono-meta text-[11px] tracking-[0.18em] uppercase text-[#C6FF4D]">
                    Portfolio Setup Checklist
                </p>
                <h2 class="mt-2 font-display text-xl font-semibold text-[#F5F5F0] sm:text-2xl">
                    {{ $setupChecklist['completed_count'] }} of {{ $setupChecklist['total_count'] }} steps complete ({{ $setupChecklist['percent'] }}%)
                </h2>
                <p class="mt-1 text-xs text-[#A3A3A3]">
                    Uncompleted settings stay cleanly hidden on the public website — zero placeholder text is ever exposed.
                </p>
            </div>

            <div class="w-full sm:w-56">
                <div class="h-2 w-full bg-[#111111]">
                    <div class="h-2 bg-[#C6FF4D] transition-all duration-300" style="width: {{ $setupChecklist['percent'] }}%"></div>
                </div>
            </div>
        </div>

        <ul class="mt-5 grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($setupChecklist['items'] as $step)
                <li class="flex items-center justify-between gap-3 border {{ $step['done'] ? 'border-[#C6FF4D]/40 bg-[#111111]' : 'border-[#333333] bg-[#111111]/70' }} px-4 py-3">
                    <div class="flex min-w-0 items-center gap-3">
                        <span
                            aria-hidden="true"
                            class="flex h-5 w-5 shrink-0 items-center justify-center border font-mono-meta text-[10px] {{ $step['done'] ? 'border-[#C6FF4D] bg-[#C6FF4D] font-bold text-[#111111]' : ($step['skipped'] ? 'border-[#A3A3A3]/50 text-[#A3A3A3]' : 'border-[#333333] text-[#A3A3A3]') }}"
                        >
                            @if ($step['done'])
                                &#10003;
                            @elseif ($step['skipped'])
                                &ndash;
                            @endif
                        </span>
                        <a href="{{ $step['route'] }}" class="truncate text-xs font-medium {{ $step['done'] ? 'text-[#F5F5F0]' : 'text-[#A3A3A3] hover:text-[#C6FF4D]' }}">
                            {{ $step['label'] }}
                        </a>
                    </div>

                    <div class="flex shrink-0 items-center gap-2">
                        @if (! $step['done'] && $step['optional'])
                            <form method="POST" action="{{ route('admin.setup.toggle') }}">
                                @csrf
                                <input type="hidden" name="step" value="{{ $step['key'] }}">
                                <button type="submit" class="font-mono-meta text-[10px] uppercase text-[#A3A3A3] hover:text-[#F5F5F0]">
                                    {{ $step['skipped'] ? 'Undo' : 'Skip' }}
                                </button>
                            </form>
                        @endif

                        @if (! $step['done'])
                            <a href="{{ $step['route'] }}" class="font-mono-meta text-[10px] uppercase text-[#C6FF4D] hover:underline">
                                Set &rarr;
                            </a>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    </section>

    <!-- Metrics Grid -->
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 xl:grid-cols-6">
        <div class="border border-[#333333] bg-[#1A1A1A] p-5">
            <p class="font-mono-meta text-[10px] tracking-[0.16em] uppercase text-[#A3A3A3]">Projects</p>
            <p class="mt-2 font-display text-3xl font-bold text-[#F5F5F0]">{{ $stats['total'] }}</p>
        </div>

        <div class="border border-[#333333] bg-[#1A1A1A] p-5">
            <p class="font-mono-meta text-[10px] tracking-[0.16em] uppercase text-[#C6FF4D]">Published</p>
            <p class="mt-2 font-display text-3xl font-bold text-[#F5F5F0]">{{ $stats['published'] }}</p>
        </div>

        <div class="border border-[#333333] bg-[#1A1A1A] p-5">
            <p class="font-mono-meta text-[10px] tracking-[0.16em] uppercase text-[#A3A3A3]">Drafts</p>
            <p class="mt-2 font-display text-3xl font-bold text-[#F5F5F0]">{{ $stats['draft'] }}</p>
        </div>

        <div class="border border-[#333333] bg-[#1A1A1A] p-5">
            <p class="font-mono-meta text-[10px] tracking-[0.16em] uppercase text-[#C6FF4D]">Featured</p>
            <p class="mt-2 font-display text-3xl font-bold text-[#F5F5F0]">{{ $stats['featured'] }}</p>
        </div>

        <div class="border border-[#333333] bg-[#1A1A1A] p-5">
            <p class="font-mono-meta text-[10px] tracking-[0.16em] uppercase text-[#A3A3A3]">Active Skills</p>
            <p class="mt-2 font-display text-3xl font-bold text-[#F5F5F0]">{{ $stats['skills'] }}</p>
        </div>

        <div class="border border-[#333333] bg-[#1A1A1A] p-5">
            <p class="font-mono-meta text-[10px] tracking-[0.16em] uppercase text-[#A3A3A3]">Media Files</p>
            <p class="mt-2 font-display text-3xl font-bold text-[#F5F5F0]">{{ $stats['media'] }}</p>
        </div>
    </div>

    <!-- Recent Projects & System Status -->
    <div class="mt-8 grid grid-cols-1 gap-8 xl:grid-cols-12">
        <div class="border border-[#333333] bg-[#1A1A1A] xl:col-span-8">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#333333] px-6 py-5">
                <div>
                    <h2 class="font-display text-xl font-semibold text-[#F5F5F0]">Recent Projects</h2>
                    <p class="mt-1 text-xs text-[#A3A3A3]">Latest updated entries across published and draft projects.</p>
                </div>

                <a
                    href="{{ route('admin.projects.index') }}"
                    class="font-mono-meta text-xs tracking-[0.14em] uppercase text-[#C6FF4D] hover:underline"
                >
                    Manage All &rarr;
                </a>
            </div>

            @if ($recentProjects->isEmpty())
                <div class="p-10 text-center">
                    <p class="font-display text-xl font-semibold text-[#F5F5F0]">No projects in the database yet.</p>
                    <p class="mx-auto mt-2 max-w-md text-sm text-[#A3A3A3]">
                        Add your first hosted website or full-stack project to showcase it on your public portfolio.
                    </p>
                    <a
                        href="{{ route('admin.projects.create') }}"
                        class="btn-editorial btn-editorial-primary mt-6 px-6 py-3 font-mono-meta text-xs font-semibold tracking-[0.14em] uppercase"
                    >
                        <span>+ Create First Project</span>
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-[#333333] bg-[#111111] font-mono-meta text-[10px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                            <tr>
                                <th class="px-6 py-3.5">Project</th>
                                <th class="px-6 py-3.5">Status</th>
                                <th class="px-6 py-3.5">Hosted URL</th>
                                <th class="px-6 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#333333]">
                            @foreach ($recentProjects as $project)
                                <tr class="transition-colors hover:bg-[#111111]/60">
                                    <td class="px-6 py-4">
                                        <p class="font-display font-semibold text-[#F5F5F0]">{{ $project->title }}</p>
                                        <p class="mt-0.5 font-mono-meta text-[11px] text-[#A3A3A3]">
                                            {{ $project->category }} &middot; {{ $project->images_count }} gallery {{ $project->images_count === 1 ? 'image' : 'images' }}
                                        </p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-1.5">
                                            @if ($project->published)
                                                <span class="border border-[#C6FF4D]/60 bg-[#C6FF4D]/10 px-2 py-0.5 font-mono-meta text-[10px] uppercase text-[#C6FF4D]">
                                                    Published
                                                </span>
                                            @else
                                                <span class="border border-[#333333] bg-[#111111] px-2 py-0.5 font-mono-meta text-[10px] uppercase text-[#A3A3A3]">
                                                    Draft
                                                </span>
                                            @endif

                                            @if ($project->featured)
                                                <span class="border border-sky-400/50 bg-sky-400/10 px-2 py-0.5 font-mono-meta text-[10px] uppercase text-sky-300">
                                                    Featured
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-mono-meta text-[11px]">
                                        @if ($project->live_url)
                                            <a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer" class="text-[#C6FF4D] hover:underline">
                                                Live &nearr;
                                            </a>
                                        @else
                                            <span class="text-[#A3A3A3]/50">—</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right font-mono-meta text-xs">
                                        <div class="inline-flex items-center gap-3">
                                            <a href="{{ route('admin.projects.preview', $project) }}" target="_blank" class="text-[#A3A3A3] hover:text-[#F5F5F0]">
                                                Preview
                                            </a>
                                            <a href="{{ route('admin.projects.edit', $project) }}" class="text-[#C6FF4D] hover:underline">
                                                Edit
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- System & Email Status -->
        <div class="space-y-6 xl:col-span-4">
            <div class="border border-[#333333] bg-[#1A1A1A] p-6">
                <p class="font-mono-meta text-[10px] tracking-[0.18em] uppercase text-[#C6FF4D]">Quick Manage</p>
                <div class="mt-4 grid grid-cols-1 gap-2.5">
                    <a href="{{ route('admin.settings.profile') }}" class="btn-editorial btn-editorial-outline px-4 py-2.5 font-mono-meta text-xs tracking-[0.12em] uppercase">
                        Edit Profile &amp; Resume
                    </a>
                    <a href="{{ route('admin.settings.content') }}" class="btn-editorial btn-editorial-outline px-4 py-2.5 font-mono-meta text-xs tracking-[0.12em] uppercase">
                        Edit Hero &amp; About Copy
                    </a>
                    <a href="{{ route('admin.skills.index') }}" class="btn-editorial btn-editorial-outline px-4 py-2.5 font-mono-meta text-xs tracking-[0.12em] uppercase">
                        Manage Skills ({{ $stats['skills'] }})
                    </a>
                    <a href="{{ route('admin.social-links.index') }}" class="btn-editorial btn-editorial-outline px-4 py-2.5 font-mono-meta text-xs tracking-[0.12em] uppercase">
                        Manage Social Links ({{ $stats['socials'] }})
                    </a>
                </div>
            </div>

            <div class="border border-[#333333] bg-[#1A1A1A] p-6">
                <p class="font-mono-meta text-[10px] tracking-[0.18em] uppercase text-[#A3A3A3]">Infrastructure Status</p>
                <dl class="mt-4 space-y-3 font-mono-meta text-xs">
                    <div class="flex items-center justify-between border-b border-[#333333] pb-2.5">
                        <dt class="text-[#A3A3A3]">Database</dt>
                        <dd class="uppercase text-[#F5F5F0]">{{ config('database.default') }}</dd>
                    </div>
                    <div class="flex items-center justify-between border-b border-[#333333] pb-2.5">
                        <dt class="text-[#A3A3A3]">Media Disk</dt>
                        <dd class="uppercase text-[#C6FF4D]">{{ $mediaDisk }}</dd>
                    </div>
                    <div class="flex items-center justify-between border-b border-[#333333] pb-2.5">
                        <dt class="text-[#A3A3A3]">Media Delivery</dt>
                        <dd class="uppercase text-[#F5F5F0]">{{ $mediaDisk === 'public' ? 'Public Symlink' : $mediaServeMode }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-[#A3A3A3]">Contact Email</dt>
                        <dd class="{{ $smtpStatus['operational'] ? 'text-[#C6FF4D]' : 'text-amber-300' }}">
                            {{ $smtpStatus['operational'] ? 'OPERATIONAL' : 'SETUP NEEDED' }}
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
@endsection
