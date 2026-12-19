@extends('layouts.admin', [
    'title' => 'Manage Projects',
    'kicker' => '02 / Projects',
    'heading' => 'Project Management',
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
    <!-- Search & Filter Bar -->
    <form method="GET" action="{{ route('admin.projects.index') }}" class="border border-[#333333] bg-[#1A1A1A] p-5">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
            <div class="md:col-span-5">
                <label for="filter-search" class="block font-mono-meta text-[10px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                    Search
                </label>
                <input
                    id="filter-search"
                    type="search"
                    name="search"
                    value="{{ $filters['search'] }}"
                    placeholder="Title, slug, or description..."
                    class="mt-1.5 w-full border border-[#333333] bg-[#111111] px-3.5 py-2.5 text-sm text-[#F5F5F0] placeholder-[#A3A3A3]/50 focus:border-[#C6FF4D] focus:outline-none"
                >
            </div>

            <div class="md:col-span-3">
                <label for="filter-category" class="block font-mono-meta text-[10px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                    Category
                </label>
                <select
                    id="filter-category"
                    name="category"
                    class="mt-1.5 w-full border border-[#333333] bg-[#111111] px-3.5 py-2.5 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                >
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected($filters['category'] === $category)>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="filter-status" class="block font-mono-meta text-[10px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                    Status
                </label>
                <select
                    id="filter-status"
                    name="status"
                    class="mt-1.5 w-full border border-[#333333] bg-[#111111] px-3.5 py-2.5 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                >
                    <option value="all" @selected($filters['status'] === 'all')>All</option>
                    <option value="published" @selected($filters['status'] === 'published')>Published</option>
                    <option value="draft" @selected($filters['status'] === 'draft')>Draft</option>
                    <option value="featured" @selected($filters['status'] === 'featured')>Featured</option>
                </select>
            </div>

            <div class="flex items-end gap-2 md:col-span-2">
                <button
                    type="submit"
                    class="btn-editorial btn-editorial-primary w-full px-4 py-2.5 font-mono-meta text-xs font-semibold tracking-[0.14em] uppercase"
                >
                    Filter
                </button>
                @if ($filters['search'] !== '' || $filters['category'] !== '' || $filters['status'] !== 'all')
                    <a
                        href="{{ route('admin.projects.index') }}"
                        class="border border-[#333333] bg-[#111111] px-3 py-2.5 font-mono-meta text-xs uppercase text-[#A3A3A3] hover:text-[#F5F5F0]"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </div>
    </form>

    <!-- Projects Table -->
    <div class="mt-6 border border-[#333333] bg-[#1A1A1A]">
        @if ($projects->isEmpty())
            <div class="p-12 text-center">
                <p class="font-display text-2xl font-semibold text-[#F5F5F0]">No matching projects found.</p>
                <p class="mx-auto mt-2 max-w-md text-sm text-[#A3A3A3]">
                    @if ($filters['search'] !== '' || $filters['category'] !== '' || $filters['status'] !== 'all')
                        Try clearing your search or status filter, or create a new project.
                    @else
                        Start by adding your first hosted website or full-stack project.
                    @endif
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a
                        href="{{ route('admin.projects.create') }}"
                        class="btn-editorial btn-editorial-primary px-6 py-3 font-mono-meta text-xs font-semibold tracking-[0.14em] uppercase"
                    >
                        <span>+ Add Project</span>
                    </a>
                    @if ($filters['search'] !== '' || $filters['category'] !== '' || $filters['status'] !== 'all')
                        <a
                            href="{{ route('admin.projects.index') }}"
                            class="btn-editorial btn-editorial-outline px-5 py-3 font-mono-meta text-xs tracking-[0.14em] uppercase"
                        >
                            <span>Clear Filters</span>
                        </a>
                    @endif
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[#333333] bg-[#111111] font-mono-meta text-[10px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        <tr>
                            <th class="px-5 py-3.5">Order</th>
                            <th class="px-5 py-3.5">Project</th>
                            <th class="px-5 py-3.5">Category</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">URLs</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#333333]">
                        @foreach ($projects as $project)
                            @php
                                $thumbUrl = $media->url($project->thumbnail_path);
                            @endphp
                            <tr class="transition-colors hover:bg-[#111111]/60">
                                <!-- Inline Sort Order -->
                                <td class="px-5 py-4 align-top">
                                    <form method="POST" action="{{ route('admin.projects.order', $project) }}" class="flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <label class="sr-only" for="order-{{ $project->id }}">Display order</label>
                                        <input
                                            id="order-{{ $project->id }}"
                                            type="number"
                                            name="sort_order"
                                            min="0"
                                            max="9999"
                                            value="{{ $project->sort_order }}"
                                            class="w-16 border border-[#333333] bg-[#111111] px-2 py-1 font-mono-meta text-xs text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                                        >
                                        <button
                                            type="submit"
                                            title="Save display order"
                                            class="border border-[#333333] px-2 py-1 font-mono-meta text-[10px] uppercase text-[#A3A3A3] hover:border-[#C6FF4D] hover:text-[#C6FF4D]"
                                        >
                                            Set
                                        </button>
                                    </form>
                                </td>

                                <!-- Thumbnail + Title -->
                                <td class="px-5 py-4 align-top">
                                    <div class="flex items-start gap-3.5">
                                        <div class="h-12 w-20 shrink-0 overflow-hidden border border-[#333333] bg-[#111111]">
                                            @if ($thumbUrl)
                                                <img src="{{ $thumbUrl }}" alt="{{ $project->title }}" class="h-full w-full object-cover">
                                            @else
                                                <div class="flex h-full w-full items-center justify-center font-mono-meta text-[9px] uppercase text-[#A3A3A3]/60">
                                                    No Img
                                                </div>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.projects.edit', $project) }}" class="font-display font-semibold text-[#F5F5F0] hover:text-[#C6FF4D]">
                                                {{ $project->title }}
                                            </a>
                                            <p class="mt-0.5 font-mono-meta text-[11px] text-[#A3A3A3]">
                                                /{{ $project->slug }}
                                                @if ($project->year)
                                                    &middot; {{ $project->year }}
                                                @endif
                                                &middot; {{ $project->images_count }} {{ $project->images_count === 1 ? 'shot' : 'shots' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4 align-top font-mono-meta text-xs text-[#A3A3A3]">
                                    {{ $project->category }}
                                </td>

                                <!-- Interactive Publish & Feature Toggles -->
                                <td class="px-5 py-4 align-top">
                                    <div class="flex flex-wrap gap-2">
                                        <form method="POST" action="{{ route('admin.projects.toggle-published', $project) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                title="Toggle published status"
                                                class="border px-2.5 py-1 font-mono-meta text-[10px] tracking-[0.12em] uppercase transition-colors {{ $project->published ? 'border-[#C6FF4D]/60 bg-[#C6FF4D]/10 text-[#C6FF4D] hover:bg-[#C6FF4D]/20' : 'border-[#333333] bg-[#111111] text-[#A3A3A3] hover:border-[#F5F5F0]/50 hover:text-[#F5F5F0]' }}"
                                            >
                                                {{ $project->published ? 'Published' : 'Draft' }}
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.projects.toggle-featured', $project) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                title="Toggle featured on homepage"
                                                class="border px-2.5 py-1 font-mono-meta text-[10px] tracking-[0.12em] uppercase transition-colors {{ $project->featured ? 'border-sky-400/60 bg-sky-400/10 text-sky-300 hover:bg-sky-400/20' : 'border-[#333333] bg-[#111111] text-[#A3A3A3]/70 hover:border-sky-400/50 hover:text-sky-300' }}"
                                            >
                                                {{ $project->featured ? 'Featured' : 'Standard' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>

                                <td class="px-5 py-4 align-top font-mono-meta text-[11px]">
                                    <div class="flex flex-col gap-1">
                                        @if ($project->live_url)
                                            <a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer" class="text-[#C6FF4D] hover:underline">
                                                Live Site &nearr;
                                            </a>
                                        @else
                                            <span class="text-[#A3A3A3]/50">Live: —</span>
                                        @endif

                                        @if ($project->github_url)
                                            <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer" class="text-[#A3A3A3] hover:text-[#F5F5F0]">
                                                GitHub &nearr;
                                            </a>
                                        @else
                                            <span class="text-[#A3A3A3]/50">GitHub: —</span>
                                        @endif
                                    </div>
                                </td>

                                <!-- Actions -->
                                <td class="px-5 py-4 text-right align-top font-mono-meta text-xs">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-3">
                                        <a
                                            href="{{ route('admin.projects.preview', $project) }}"
                                            target="_blank"
                                            class="text-[#A3A3A3] transition-colors hover:text-[#F5F5F0]"
                                        >
                                            Preview
                                        </a>
                                        <a
                                            href="{{ route('admin.projects.edit', $project) }}"
                                            class="text-[#C6FF4D] hover:underline"
                                        >
                                            Edit
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.projects.destroy', $project) }}"
                                            data-confirm-delete="Delete '{{ $project->title }}' and its unused uploaded screenshots? This cannot be undone."
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-300/80 transition-colors hover:text-red-300">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($projects->hasPages())
                <div class="border-t border-[#333333] px-5 py-4">
                    {{ $projects->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
