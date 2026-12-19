@extends('layouts.admin', [
    'title' => 'SEO Settings',
    'kicker' => 'Configuration / Search & Social Metadata',
    'heading' => 'SEO & Open Graph Settings',
])

@section('content')
    <form method="POST" action="{{ route('admin.settings.seo.update') }}" enctype="multipart/form-data" class="space-y-8" novalidate>
        @csrf
        @method('PUT')

        <!-- Global Defaults -->
        <section class="border border-[#333333] bg-[#1A1A1A] p-6 sm:p-8">
            <h2 class="border-b border-[#333333] pb-4 font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                01 / Global SEO &amp; Open Graph Defaults
            </h2>

            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label for="default_title" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Default Site Title</label>
                    <input
                        id="default_title"
                        type="text"
                        name="default_title"
                        value="{{ old('default_title', $seo['default_title']) }}"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="default_keywords" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Default Keywords (Optional)</label>
                    <input
                        id="default_keywords"
                        type="text"
                        name="default_keywords"
                        value="{{ old('default_keywords', $seo['default_keywords']) }}"
                        placeholder="Full-stack Web Developer, Laravel, Web Applications"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label for="default_description" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Default Meta Description</label>
                    <textarea
                        id="default_description"
                        name="default_description"
                        rows="2"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >{{ old('default_description', $seo['default_description']) }}</textarea>
                </div>

                <div>
                    <label for="og_title" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Open Graph Title (Optional override)</label>
                    <input
                        id="og_title"
                        type="text"
                        name="og_title"
                        value="{{ old('og_title', $seo['og_title']) }}"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="og_description" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Open Graph Description (Optional override)</label>
                    <input
                        id="og_description"
                        type="text"
                        name="og_description"
                        value="{{ old('og_description', $seo['og_description']) }}"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div class="sm:col-span-2 grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <x-admin-image-picker
                        label="Open Graph Preview Image (1200x630 recommended)"
                        file-field="og_image_file"
                        select-field="og_image_select"
                        remove-field="remove_og_image"
                        :current-path="$seo['og_image_path']"
                        :current-url="$seo['og_image_url']"
                        :library-images="$libraryImages"
                    />

                    <x-admin-image-picker
                        label="Site Favicon (SVG, PNG, ICO, WebP)"
                        file-field="favicon_file"
                        select-field="favicon_select"
                        remove-field="remove_favicon"
                        :current-path="$seo['favicon_path']"
                        :current-url="$seo['favicon_path'] ? $seo['favicon_url'] : null"
                        :library-images="$libraryImages"
                        accept="image/svg+xml,image/png,image/x-icon,image/webp"
                        hint="PNG, SVG, ICO, or WebP up to 1 MB"
                    />
                </div>
            </div>
        </section>

        <!-- Page-Specific Overrides -->
        <section class="border border-[#333333] bg-[#1A1A1A] p-6 sm:p-8">
            <h2 class="border-b border-[#333333] pb-4 font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                02 / Page-Specific SEO Overrides (Optional)
            </h2>

            <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">
                @foreach (['home' => 'Homepage (/)', 'about' => 'About (/about)', 'projects' => 'Projects (/projects)', 'contact' => 'Contact (/contact)'] as $pageKey => $pageLabel)
                    @php
                        $override = $seo['page_seo'][$pageKey] ?? [];
                    @endphp
                    <div class="space-y-4 border border-[#333333] bg-[#111111] p-5">
                        <p class="font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#F5F5F0]">{{ $pageLabel }}</p>

                        <div>
                            <label class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Custom Title</label>
                            <input
                                type="text"
                                name="page_seo[{{ $pageKey }}][title]"
                                value="{{ old("page_seo.{$pageKey}.title", $override['title'] ?? '') }}"
                                placeholder="Leave empty for automatic title"
                                class="mt-1.5 w-full border border-[#333333] bg-[#1A1A1A] px-3 py-2 text-xs text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                            >
                        </div>

                        <div>
                            <label class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Custom Meta Description</label>
                            <textarea
                                name="page_seo[{{ $pageKey }}][description]"
                                rows="2"
                                placeholder="Leave empty to use default meta description"
                                class="mt-1.5 w-full border border-[#333333] bg-[#1A1A1A] px-3 py-2 text-xs text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                            >{{ old("page_seo.{$pageKey}.description", $override['description'] ?? '') }}</textarea>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <button
            type="submit"
            class="btn-editorial btn-editorial-primary px-8 py-4 font-mono-meta text-xs font-semibold tracking-[0.16em] uppercase"
        >
            Save SEO Settings
        </button>
    </form>
@endsection
