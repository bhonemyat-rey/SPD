@extends('layouts.admin', [
    'title' => 'Social Links',
    'kicker' => 'Content Management / Social Profiles',
    'heading' => 'Social Links Management',
])

@section('content')
    <div class="grid grid-cols-1 gap-8 xl:grid-cols-12">
        <!-- Add Social Profile Form -->
        <section class="border border-[#333333] bg-[#1A1A1A] p-6 xl:col-span-4">
            <h2 class="border-b border-[#333333] pb-4 font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                Add Social Profile
            </h2>

            <form method="POST" action="{{ route('admin.social-links.store') }}" class="mt-5 space-y-4" novalidate>
                @csrf

                <div>
                    <label for="new-platform" class="block font-mono-meta text-[10px] tracking-[0.16em] uppercase text-[#A3A3A3]">Platform *</label>
                    <select
                        id="new-platform"
                        name="platform"
                        required
                        class="mt-1.5 w-full border border-[#333333] bg-[#111111] px-3.5 py-2.5 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                        @foreach ($platforms as $key => $platformLabel)
                            <option value="{{ $key }}" @selected(old('platform') === $key)>{{ $platformLabel }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="new-label" class="block font-mono-meta text-[10px] tracking-[0.16em] uppercase text-[#A3A3A3]">Display Label *</label>
                    <input
                        id="new-label"
                        type="text"
                        name="label"
                        required
                        value="{{ old('label') }}"
                        placeholder="e.g. GitHub"
                        class="mt-1.5 w-full border border-[#333333] bg-[#111111] px-3.5 py-2.5 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="new-handle" class="block font-mono-meta text-[10px] tracking-[0.16em] uppercase text-[#A3A3A3]">Username / Handle</label>
                    <input
                        id="new-handle"
                        type="text"
                        name="handle"
                        value="{{ old('handle') }}"
                        placeholder="@username"
                        class="mt-1.5 w-full border border-[#333333] bg-[#111111] px-3.5 py-2.5 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="new-url" class="block font-mono-meta text-[10px] tracking-[0.16em] uppercase text-[#A3A3A3]">Full Profile URL *</label>
                    <input
                        id="new-url"
                        type="url"
                        name="url"
                        required
                        value="{{ old('url') }}"
                        placeholder="https://github.com/username"
                        class="mt-1.5 w-full border border-[#333333] bg-[#111111] px-3.5 py-2.5 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="new-icon" class="block font-mono-meta text-[10px] tracking-[0.16em] uppercase text-[#A3A3A3]">Icon ID</label>
                        <input
                            id="new-icon"
                            type="text"
                            name="icon"
                            value="{{ old('icon') }}"
                            placeholder="github"
                            class="mt-1.5 w-full border border-[#333333] bg-[#111111] px-3 py-2 font-mono-meta text-xs text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                        >
                    </div>
                    <div>
                        <label for="new-order" class="block font-mono-meta text-[10px] tracking-[0.16em] uppercase text-[#A3A3A3]">Order</label>
                        <input
                            id="new-order"
                            type="number"
                            min="0"
                            name="sort_order"
                            value="{{ old('sort_order', $links->count() + 1) }}"
                            class="mt-1.5 w-full border border-[#333333] bg-[#111111] px-3 py-2 font-mono-meta text-xs text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                        >
                    </div>
                </div>

                <label class="flex items-center gap-2.5 text-xs text-[#F5F5F0]">
                    <input type="checkbox" name="is_active" value="1" checked class="h-4 w-4 accent-[#C6FF4D]">
                    <span>Active (visible on public website)</span>
                </label>

                <button
                    type="submit"
                    class="btn-editorial btn-editorial-primary w-full px-5 py-3 font-mono-meta text-xs font-semibold tracking-[0.14em] uppercase"
                >
                    + Add Social Link
                </button>
            </form>
        </section>

        <!-- Existing Social Links -->
        <section class="border border-[#333333] bg-[#1A1A1A] p-6 xl:col-span-8">
            <div class="border-b border-[#333333] pb-4">
                <h2 class="font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                    Configured Profiles ({{ $links->count() }})
                </h2>
                <p class="mt-1 text-xs text-[#A3A3A3]">Only active profiles with valid HTTP/HTTPS URLs appear publicly.</p>
            </div>

            @if ($links->isEmpty())
                <div class="py-12 text-center">
                    <p class="font-display text-lg font-semibold text-[#F5F5F0]">No social profiles added yet.</p>
                    <p class="mt-1 text-xs text-[#A3A3A3]">Add your GitHub, LinkedIn, or other links on the left.</p>
                </div>
            @else
                <div class="mt-5 space-y-4">
                    @foreach ($links as $link)
                        <div class="border border-[#333333] bg-[#111111] p-5">
                            <form method="POST" action="{{ route('admin.social-links.update', $link) }}" class="grid grid-cols-1 gap-3 sm:grid-cols-12">
                                @csrf
                                @method('PUT')

                                <div class="sm:col-span-3">
                                    <label class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Platform</label>
                                    <select name="platform" class="mt-1 w-full border border-[#333333] bg-[#1A1A1A] px-2.5 py-2 text-xs text-[#F5F5F0]">
                                        @foreach ($platforms as $key => $platformLabel)
                                            <option value="{{ $key }}" @selected($link->platform === $key)>{{ $platformLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="sm:col-span-3">
                                    <label class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Label</label>
                                    <input type="text" name="label" value="{{ $link->label }}" required class="mt-1 w-full border border-[#333333] bg-[#1A1A1A] px-2.5 py-2 text-xs text-[#F5F5F0]">
                                </div>

                                <div class="sm:col-span-3">
                                    <label class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Handle</label>
                                    <input type="text" name="handle" value="{{ $link->handle }}" class="mt-1 w-full border border-[#333333] bg-[#1A1A1A] px-2.5 py-2 text-xs text-[#F5F5F0]">
                                </div>

                                <div class="sm:col-span-3">
                                    <label class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Order</label>
                                    <input type="number" min="0" name="sort_order" value="{{ $link->sort_order }}" class="mt-1 w-full border border-[#333333] bg-[#1A1A1A] px-2.5 py-2 font-mono-meta text-xs text-[#F5F5F0]">
                                </div>

                                <div class="sm:col-span-8">
                                    <label class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">URL</label>
                                    <input type="url" name="url" value="{{ $link->url }}" required class="mt-1 w-full border border-[#333333] bg-[#1A1A1A] px-2.5 py-2 font-mono-meta text-xs text-[#F5F5F0]">
                                </div>

                                <div class="flex items-end justify-between gap-2 sm:col-span-4">
                                    <label class="inline-flex items-center gap-2 text-xs text-[#F5F5F0]">
                                        <input type="checkbox" name="is_active" value="1" @checked($link->is_active) class="accent-[#C6FF4D]">
                                        <span>Active</span>
                                    </label>

                                    <button type="submit" class="border border-[#C6FF4D] bg-[#C6FF4D]/10 px-3 py-2 font-mono-meta text-[10px] uppercase text-[#C6FF4D] hover:bg-[#C6FF4D] hover:text-[#111111]">
                                        Save
                                    </button>
                                </div>
                            </form>

                            <div class="mt-3 flex items-center justify-between border-t border-[#333333]/80 pt-3 font-mono-meta text-[10px]">
                                <div class="flex items-center gap-3">
                                    <span class="{{ $link->is_active ? 'text-[#C6FF4D]' : 'text-[#A3A3A3]' }}">
                                        {{ $link->is_active ? 'ACTIVE' : 'DISABLED' }}
                                    </span>
                                    <form method="POST" action="{{ route('admin.social-links.toggle', $link) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="uppercase text-[#A3A3A3] hover:text-[#F5F5F0]">
                                            {{ $link->is_active ? 'Disable' : 'Enable' }}
                                        </button>
                                    </form>
                                </div>

                                <form method="POST" action="{{ route('admin.social-links.destroy', $link) }}" data-confirm-delete="Delete '{{ $link->label }}' social link?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="uppercase text-red-300/80 hover:text-red-300">Delete</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
