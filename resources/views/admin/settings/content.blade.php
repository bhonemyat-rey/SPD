@extends('layouts.admin', [
    'title' => 'Page Content',
    'kicker' => 'Content Management / Editorial Copy',
    'heading' => 'Hero, About & Public Page Content',
])

@section('content')
    @php
        $whatIDoRows = old('about_what_i_do', $about['what_i_do']);
        if (count($whatIDoRows) < 3) {
            for ($i = count($whatIDoRows); $i < 3; $i++) {
                $whatIDoRows[] = ['title' => '', 'summary' => ''];
            }
        }
        $approachRows = old('about_approach', $about['approach']);
        if (count($approachRows) < 4) {
            for ($i = count($approachRows); $i < 4; $i++) {
                $approachRows[] = ['label' => '', 'description' => ''];
            }
        }
    @endphp

    <form method="POST" action="{{ route('admin.settings.content.update') }}" enctype="multipart/form-data" class="space-y-8" novalidate>
        @csrf
        @method('PUT')

        <!-- A. HERO SECTION -->
        <section class="border border-[#333333] bg-[#1A1A1A] p-6 sm:p-8">
            <h2 class="border-b border-[#333333] pb-4 font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                01 / Hero Section
            </h2>

            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="hero_main_heading" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Main Heading *</label>
                    <input
                        id="hero_main_heading"
                        type="text"
                        name="hero_main_heading"
                        required
                        value="{{ old('hero_main_heading', $hero['main_heading']) }}"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 font-display text-base text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label for="hero_secondary_heading" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Secondary Heading / Tagline</label>
                    <input
                        id="hero_secondary_heading"
                        type="text"
                        name="hero_secondary_heading"
                        value="{{ old('hero_secondary_heading', $hero['secondary_heading']) }}"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label for="hero_description" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Hero Supporting Description</label>
                    <textarea
                        id="hero_description"
                        name="hero_description"
                        rows="2"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >{{ old('hero_description', $hero['description']) }}</textarea>
                </div>

                <div>
                    <label for="hero_primary_button_text" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Primary Button Text</label>
                    <input
                        id="hero_primary_button_text"
                        type="text"
                        name="hero_primary_button_text"
                        value="{{ old('hero_primary_button_text', $hero['primary_button_text']) }}"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="hero_primary_button_link" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Primary Button Link</label>
                    <input
                        id="hero_primary_button_link"
                        type="text"
                        name="hero_primary_button_link"
                        value="{{ old('hero_primary_button_link', $hero['primary_button_link']) }}"
                        placeholder="/projects"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 font-mono-meta text-xs text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="hero_secondary_button_text" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Secondary Button Text</label>
                    <input
                        id="hero_secondary_button_text"
                        type="text"
                        name="hero_secondary_button_text"
                        value="{{ old('hero_secondary_button_text', $hero['secondary_button_text']) }}"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="hero_secondary_button_link" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Secondary Button Link</label>
                    <input
                        id="hero_secondary_button_link"
                        type="text"
                        name="hero_secondary_button_link"
                        value="{{ old('hero_secondary_button_link', $hero['secondary_button_link']) }}"
                        placeholder="/contact"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 font-mono-meta text-xs text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div class="sm:col-span-2 grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <x-admin-image-picker
                        label="Hero Background Image (Optional)"
                        file-field="hero_bg_file"
                        select-field="hero_bg_select"
                        remove-field="remove_hero_bg"
                        :current-path="$hero['background_image_path']"
                        :current-url="$hero['background_image_url']"
                        :library-images="$libraryImages"
                    />

                    <x-admin-image-picker
                        label="Hero Editorial Visual (Optional)"
                        file-field="hero_visual_file"
                        select-field="hero_visual_select"
                        remove-field="remove_hero_visual"
                        :current-path="$hero['visual_image_path']"
                        :current-url="$hero['visual_image_url']"
                        :library-images="$libraryImages"
                    />
                </div>
            </div>
        </section>

        <!-- B. ABOUT PAGE & HOMEPAGE ABOUT PREVIEW -->
        <section class="border border-[#333333] bg-[#1A1A1A] p-6 sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#333333] pb-4">
                <h2 class="font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                    02 / About Page &amp; Preview Section
                </h2>

                <label class="inline-flex cursor-pointer items-center gap-2.5 text-xs text-[#F5F5F0]">
                    <input
                        type="checkbox"
                        name="about_is_visible"
                        value="1"
                        @checked(old('about_is_visible', $about['is_visible']))
                        class="h-4 w-4 accent-[#C6FF4D]"
                    >
                    <span>Show About page &amp; homepage About preview</span>
                </label>
            </div>

            <div class="mt-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="about_heading" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">About Page Main Heading</label>
                        <input
                            id="about_heading"
                            type="text"
                            name="about_heading"
                            value="{{ old('about_heading', $about['heading']) }}"
                            class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="about_preview_heading" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Homepage About Preview Heading</label>
                        <input
                            id="about_preview_heading"
                            type="text"
                            name="about_preview_heading"
                            value="{{ old('about_preview_heading', $about['preview_heading']) }}"
                            class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                        >
                    </div>
                </div>

                <div>
                    <label for="about_preview_copy" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Homepage About Preview Summary</label>
                    <textarea
                        id="about_preview_copy"
                        name="about_preview_copy"
                        rows="3"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm leading-relaxed text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >{{ old('about_preview_copy', $about['preview_copy']) }}</textarea>
                </div>

                <div>
                    <label for="about_intro_paragraphs" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        About Introduction Paragraphs (separate paragraphs with a blank line)
                    </label>
                    <textarea
                        id="about_intro_paragraphs"
                        name="about_intro_paragraphs"
                        rows="5"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm leading-relaxed text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >{{ old('about_intro_paragraphs', implode("\n\n", $about['introduction_paragraphs'])) }}</textarea>
                </div>

                <!-- Repeatable What I Do Blocks -->
                <div class="border-t border-[#333333] pt-6">
                    <p class="font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#F5F5F0]">What I Do (Leave unused rows blank)</p>
                    <div class="mt-4 space-y-4">
                        @foreach ($whatIDoRows as $idx => $row)
                            <div class="grid grid-cols-1 gap-3 border border-[#333333] bg-[#111111] p-4 sm:grid-cols-12">
                                <div class="sm:col-span-4">
                                    <label class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Block {{ $idx + 1 }} Title</label>
                                    <input
                                        type="text"
                                        name="about_what_i_do[{{ $idx }}][title]"
                                        value="{{ $row['title'] ?? '' }}"
                                        placeholder="e.g. Full-stack Web Applications"
                                        class="mt-1 w-full border border-[#333333] bg-[#1A1A1A] px-3 py-2 text-xs text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                                    >
                                </div>
                                <div class="sm:col-span-8">
                                    <label class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Description</label>
                                    <input
                                        type="text"
                                        name="about_what_i_do[{{ $idx }}][summary]"
                                        value="{{ $row['summary'] ?? '' }}"
                                        placeholder="Describe this focus area..."
                                        class="mt-1 w-full border border-[#333333] bg-[#1A1A1A] px-3 py-2 text-xs text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                                    >
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Repeatable Development Approach Blocks -->
                <div class="border-t border-[#333333] pt-6">
                    <p class="font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#F5F5F0]">Development Approach Principles (Leave unused rows blank)</p>
                    <div class="mt-4 space-y-4">
                        @foreach ($approachRows as $idx => $row)
                            <div class="grid grid-cols-1 gap-3 border border-[#333333] bg-[#111111] p-4 sm:grid-cols-12">
                                <div class="sm:col-span-4">
                                    <label class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Principle {{ $idx + 1 }}</label>
                                    <input
                                        type="text"
                                        name="about_approach[{{ $idx }}][label]"
                                        value="{{ $row['label'] ?? '' }}"
                                        placeholder="e.g. Clarity First"
                                        class="mt-1 w-full border border-[#333333] bg-[#1A1A1A] px-3 py-2 text-xs text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                                    >
                                </div>
                                <div class="sm:col-span-8">
                                    <label class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Explanation</label>
                                    <input
                                        type="text"
                                        name="about_approach[{{ $idx }}][description]"
                                        value="{{ $row['description'] ?? '' }}"
                                        placeholder="How you apply this principle..."
                                        class="mt-1 w-full border border-[#333333] bg-[#1A1A1A] px-3 py-2 text-xs text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                                    >
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="about_goals" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Personal Goals (one per line)</label>
                    <textarea
                        id="about_goals"
                        name="about_goals"
                        rows="4"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm leading-relaxed text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >{{ old('about_goals', implode("\n", $about['goals'])) }}</textarea>
                </div>

                <x-admin-image-picker
                    label="About Page Image (Optional)"
                    file-field="about_image_file"
                    select-field="about_image_select"
                    remove-field="remove_about_image"
                    :current-path="$about['image_path']"
                    :current-url="$about['image_url']"
                    :library-images="$libraryImages"
                />
            </div>
        </section>

        <!-- C. OTHER PUBLIC PAGE SECTIONS -->
        <section class="border border-[#333333] bg-[#1A1A1A] p-6 sm:p-8">
            <h2 class="border-b border-[#333333] pb-4 font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                03 / Homepage &amp; Archive Section Copy
            </h2>

            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label for="projects_section_title" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Projects Section Title</label>
                    <input
                        id="projects_section_title"
                        type="text"
                        name="projects_section_title"
                        value="{{ old('projects_section_title', $pages['projects_section_title']) }}"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="skills_section_title" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Skills Section Title</label>
                    <input
                        id="skills_section_title"
                        type="text"
                        name="skills_section_title"
                        value="{{ old('skills_section_title', $pages['skills_section_title']) }}"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="projects_section_description" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Projects Section Description</label>
                    <textarea
                        id="projects_section_description"
                        name="projects_section_description"
                        rows="2"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >{{ old('projects_section_description', $pages['projects_section_description']) }}</textarea>
                </div>

                <div>
                    <label for="skills_section_description" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Skills Section Description</label>
                    <textarea
                        id="skills_section_description"
                        name="skills_section_description"
                        rows="2"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >{{ old('skills_section_description', $pages['skills_section_description']) }}</textarea>
                </div>

                <div>
                    <label for="contact_cta_heading" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Contact CTA Heading</label>
                    <input
                        id="contact_cta_heading"
                        type="text"
                        name="contact_cta_heading"
                        value="{{ old('contact_cta_heading', $pages['contact_cta_heading']) }}"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="contact_cta_button_text" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Contact CTA Button Text</label>
                    <input
                        id="contact_cta_button_text"
                        type="text"
                        name="contact_cta_button_text"
                        value="{{ old('contact_cta_button_text', $pages['contact_cta_button_text']) }}"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label for="contact_cta_description" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Contact CTA Description</label>
                    <textarea
                        id="contact_cta_description"
                        name="contact_cta_description"
                        rows="2"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >{{ old('contact_cta_description', $pages['contact_cta_description']) }}</textarea>
                </div>
            </div>
        </section>

        <div>
            <button
                type="submit"
                class="btn-editorial btn-editorial-primary px-8 py-4 font-mono-meta text-xs font-semibold tracking-[0.16em] uppercase"
            >
                Save All Page Content
            </button>
        </div>
    </form>
@endsection
