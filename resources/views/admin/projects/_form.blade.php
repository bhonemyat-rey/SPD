@php
    /** @var \App\Models\Project|null $project */
    $project = $project ?? null;
    $isEditing = $project !== null;
    $defaultTechnologies = $isEditing ? implode(', ', (array) ($project->technologies ?? [])) : '';
    $defaultFeatures = $isEditing ? implode("\n", (array) ($project->features ?? [])) : '';
@endphp

<div class="grid grid-cols-1 gap-8 xl:grid-cols-12">
    <!-- Left Main Column (8 cols) -->
    <div class="space-y-8 xl:col-span-8">
        <!-- Section 1: Core Project Information -->
        <section class="border border-[#333333] bg-[#1A1A1A] p-6 sm:p-8">
            <h2 class="border-b border-[#333333] pb-4 font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                01 / Core Identity
            </h2>

            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2">
                <!-- 1. Project Title -->
                <div class="sm:col-span-2">
                    <label for="project-title" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        Project Title *
                    </label>
                    <input
                        id="project-title"
                        type="text"
                        name="title"
                        value="{{ old('title', $project?->title) }}"
                        required
                        data-slug-source
                        placeholder="e.g. Client Booking Portal"
                        class="mt-2 w-full border {{ $errors->has('title') ? 'border-red-400' : 'border-[#333333]' }} bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] placeholder-[#A3A3A3]/50 focus:border-[#C6FF4D] focus:outline-none"
                    >
                    @error('title')
                        <p class="mt-1.5 font-mono-meta text-xs text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 2. Slug -->
                <div>
                    <label for="project-slug" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        URL Slug *
                    </label>
                    <input
                        id="project-slug"
                        type="text"
                        name="slug"
                        value="{{ old('slug', $project?->slug) }}"
                        data-slug-target
                        data-slug-manual="{{ $isEditing ? 'true' : 'false' }}"
                        placeholder="auto-generated-from-title"
                        class="mt-2 w-full border {{ $errors->has('slug') ? 'border-red-400' : 'border-[#333333]' }} bg-[#111111] px-4 py-3 font-mono-meta text-xs text-[#F5F5F0] placeholder-[#A3A3A3]/50 focus:border-[#C6FF4D] focus:outline-none"
                    >
                    <p class="mt-1.5 font-mono-meta text-[10px] text-[#A3A3A3]">
                        Public URL: <code class="text-[#F5F5F0]">/projects/&lt;slug&gt;</code>
                    </p>
                    @error('slug')
                        <p class="mt-1.5 font-mono-meta text-xs text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 3. Category -->
                <div>
                    <label for="project-category" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        Category *
                    </label>
                    <select
                        id="project-category"
                        name="category"
                        required
                        class="mt-2 w-full border {{ $errors->has('category') ? 'border-red-400' : 'border-[#333333]' }} bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                        <option value="">Select a category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected(old('category', $project?->category) === $category)>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                        <p class="mt-1.5 font-mono-meta text-xs text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 9. Year -->
                <div>
                    <label for="project-year" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        Development Year
                    </label>
                    <input
                        id="project-year"
                        type="text"
                        name="year"
                        value="{{ old('year', $project?->year ?? date('Y')) }}"
                        placeholder="2026"
                        class="mt-2 w-full border {{ $errors->has('year') ? 'border-red-400' : 'border-[#333333]' }} bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] placeholder-[#A3A3A3]/50 focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <!-- 10. My Role -->
                <div>
                    <label for="project-role" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        My Role
                    </label>
                    <input
                        id="project-role"
                        type="text"
                        name="role"
                        value="{{ old('role', $project?->role ?? 'Full-stack Web Development') }}"
                        placeholder="Full-stack Web Development"
                        class="mt-2 w-full border {{ $errors->has('role') ? 'border-red-400' : 'border-[#333333]' }} bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] placeholder-[#A3A3A3]/50 focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>
            </div>
        </section>

        <!-- Section 2: Case Study Narrative -->
        <section class="border border-[#333333] bg-[#1A1A1A] p-6 sm:p-8">
            <h2 class="border-b border-[#333333] pb-4 font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                02 / Project Descriptions &amp; Case Study
            </h2>

            <div class="mt-6 space-y-6">
                <!-- 4. Short Description -->
                <div>
                    <label for="project-short-description" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        Short Description *
                    </label>
                    <textarea
                        id="project-short-description"
                        name="short_description"
                        rows="2"
                        required
                        placeholder="Concise 1–2 sentence summary shown on cards and page headers."
                        class="mt-2 w-full border {{ $errors->has('short_description') ? 'border-red-400' : 'border-[#333333]' }} bg-[#111111] px-4 py-3 text-sm leading-relaxed text-[#F5F5F0] placeholder-[#A3A3A3]/50 focus:border-[#C6FF4D] focus:outline-none"
                    >{{ old('short_description', $project?->short_description) }}</textarea>
                    @error('short_description')
                        <p class="mt-1.5 font-mono-meta text-xs text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 5. Full Description -->
                <div>
                    <label for="project-description" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        Full Description *
                    </label>
                    <textarea
                        id="project-description"
                        name="description"
                        rows="5"
                        required
                        placeholder="Explain what the project does, how it works, and its technical architecture."
                        class="mt-2 w-full border {{ $errors->has('description') ? 'border-red-400' : 'border-[#333333]' }} bg-[#111111] px-4 py-3 text-sm leading-relaxed text-[#F5F5F0] placeholder-[#A3A3A3]/50 focus:border-[#C6FF4D] focus:outline-none"
                    >{{ old('description', $project?->description) }}</textarea>
                    @error('description')
                        <p class="mt-1.5 font-mono-meta text-xs text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- 6. Problem -->
                    <div>
                        <label for="project-problem" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                            Problem Addressed
                        </label>
                        <textarea
                            id="project-problem"
                            name="problem"
                            rows="3"
                            placeholder="Optional: what challenge or workflow gap existed?"
                            class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm leading-relaxed text-[#F5F5F0] placeholder-[#A3A3A3]/50 focus:border-[#C6FF4D] focus:outline-none"
                        >{{ old('problem', $project?->problem) }}</textarea>
                    </div>

                    <!-- 7. Purpose -->
                    <div>
                        <label for="project-purpose" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                            Main Purpose
                        </label>
                        <textarea
                            id="project-purpose"
                            name="purpose"
                            rows="3"
                            placeholder="Optional: the project's primary objective and target users."
                            class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm leading-relaxed text-[#F5F5F0] placeholder-[#A3A3A3]/50 focus:border-[#C6FF4D] focus:outline-none"
                        >{{ old('purpose', $project?->purpose) }}</textarea>
                    </div>
                </div>

                <!-- 8. Contribution -->
                <div>
                    <label for="project-contribution" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        My Contribution
                    </label>
                    <textarea
                        id="project-contribution"
                        name="contribution"
                        rows="3"
                        placeholder="Optional: detail what you specifically built across backend, frontend, database, and deployment."
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm leading-relaxed text-[#F5F5F0] placeholder-[#A3A3A3]/50 focus:border-[#C6FF4D] focus:outline-none"
                    >{{ old('contribution', $project?->contribution) }}</textarea>
                </div>
            </div>
        </section>

        <!-- Section 3: Technologies & Features -->
        <section class="border border-[#333333] bg-[#1A1A1A] p-6 sm:p-8">
            <h2 class="border-b border-[#333333] pb-4 font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                03 / Stack &amp; Key Features
            </h2>

            <div class="mt-6 space-y-6">
                <!-- 11. Technologies -->
                <div>
                    <label for="project-technologies" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        Technologies (comma-separated)
                    </label>
                    <input
                        id="project-technologies"
                        type="text"
                        name="technologies_input"
                        value="{{ old('technologies_input', $defaultTechnologies) }}"
                        placeholder="Laravel, PHP, MySQL, Tailwind CSS, Vite"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] placeholder-[#A3A3A3]/50 focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <!-- 12. Features -->
                <div>
                    <label for="project-features" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        Key Features (one feature per line)
                    </label>
                    <textarea
                        id="project-features"
                        name="features_input"
                        rows="5"
                        placeholder="Custom Laravel authentication and role access&#10;Real-time filtering and search&#10;Responsive editorial layout"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm leading-relaxed text-[#F5F5F0] placeholder-[#A3A3A3]/50 focus:border-[#C6FF4D] focus:outline-none"
                    >{{ old('features_input', $defaultFeatures) }}</textarea>
                </div>
            </div>
        </section>

        <!-- Section 4: Screenshots & Gallery Uploads -->
        <section class="border border-[#333333] bg-[#1A1A1A] p-6 sm:p-8">
            <h2 class="border-b border-[#333333] pb-4 font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                04 / Thumbnail &amp; Screenshot Gallery
            </h2>

            <div class="mt-6 space-y-8">
                <!-- 15. Thumbnail Upload -->
                <div>
                    <label for="project-thumbnail" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        Project Thumbnail (JPEG, PNG, WebP &middot; max 5 MB)
                    </label>

                    @if ($isEditing && ! empty($thumbnailUrl))
                        <div class="mt-3 flex flex-col gap-4 border border-[#333333] bg-[#111111] p-4 sm:flex-row sm:items-center">
                            <img
                                src="{{ $thumbnailUrl }}"
                                alt="{{ $project->title }} current thumbnail"
                                class="h-24 w-40 shrink-0 border border-[#333333] object-cover"
                            >
                            <div class="space-y-2">
                                <p class="font-mono-meta text-[11px] text-[#A3A3A3]">
                                    Current path: <code class="text-[#F5F5F0]">{{ $project->thumbnail_path }}</code>
                                </p>
                                <label class="inline-flex items-center gap-2 text-xs text-red-300">
                                    <input type="checkbox" name="remove_thumbnail" value="1" class="accent-red-400">
                                    <span>Remove current thumbnail</span>
                                </label>
                            </div>
                        </div>
                    @endif

                    <input
                        id="project-thumbnail"
                        type="file"
                        name="thumbnail"
                        accept="image/jpeg,image/png,image/webp"
                        class="mt-3 block w-full border border-[#333333] bg-[#111111] px-4 py-3 text-xs text-[#A3A3A3] file:mr-4 file:border-0 file:bg-[#C6FF4D] file:px-3.5 file:py-1.5 file:font-mono-meta file:text-[11px] file:font-semibold file:uppercase file:text-[#111111] hover:file:bg-[#F5F5F0]"
                    >
                    @error('thumbnail')
                        <p class="mt-1.5 font-mono-meta text-xs text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Existing Gallery Images (Edit Mode) -->
                @if ($isEditing && $project->images->isNotEmpty())
                    <div class="border-t border-[#333333] pt-6">
                        <h3 class="font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#F5F5F0]">
                            Existing Gallery Screenshots ({{ $project->images->count() }})
                        </h3>

                        <div class="mt-4 space-y-4">
                            @foreach ($project->images as $image)
                                @php
                                    $imgUrl = $media->url($image->image_path);
                                @endphp
                                <div class="grid grid-cols-1 gap-4 border border-[#333333] bg-[#111111] p-4 sm:grid-cols-12 sm:items-start">
                                    <div class="sm:col-span-3">
                                        @if ($imgUrl)
                                            <img src="{{ $imgUrl }}" alt="{{ $image->alt_text }}" class="aspect-[16/10] w-full border border-[#333333] object-cover">
                                        @else
                                            <div class="flex aspect-[16/10] items-center justify-center border border-[#333333] font-mono-meta text-[10px] uppercase text-[#A3A3A3]">
                                                Missing File
                                            </div>
                                        @endif
                                    </div>

                                    <div class="grid grid-cols-1 gap-3 sm:col-span-9 sm:grid-cols-12">
                                        <div class="sm:col-span-6">
                                            <label class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Alt Text</label>
                                            <input
                                                type="text"
                                                name="existing_images[{{ $image->id }}][alt_text]"
                                                value="{{ old("existing_images.{$image->id}.alt_text", $image->alt_text) }}"
                                                class="mt-1 w-full border border-[#333333] bg-[#1A1A1A] px-3 py-2 text-xs text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                                            >
                                        </div>

                                        <div class="sm:col-span-4">
                                            <label class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Caption</label>
                                            <input
                                                type="text"
                                                name="existing_images[{{ $image->id }}][caption]"
                                                value="{{ old("existing_images.{$image->id}.caption", $image->caption) }}"
                                                class="mt-1 w-full border border-[#333333] bg-[#1A1A1A] px-3 py-2 text-xs text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                                            >
                                        </div>

                                        <div class="sm:col-span-2">
                                            <label class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Order</label>
                                            <input
                                                type="number"
                                                min="0"
                                                max="9999"
                                                name="existing_images[{{ $image->id }}][sort_order]"
                                                value="{{ old("existing_images.{$image->id}.sort_order", $image->sort_order) }}"
                                                class="mt-1 w-full border border-[#333333] bg-[#1A1A1A] px-2.5 py-2 font-mono-meta text-xs text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                                            >
                                        </div>

                                        <div class="sm:col-span-12">
                                            <label class="inline-flex items-center gap-2 text-xs text-red-300">
                                                <input type="checkbox" name="existing_images[{{ $image->id }}][delete]" value="1" class="accent-red-400">
                                                <span>Delete this screenshot on save</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- 16. Multiple Gallery Image Uploads -->
                <div class="border-t border-[#333333] pt-6">
                    <label for="project-gallery-images" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        Upload Gallery Screenshots (Multiple JPEG, PNG, WebP &middot; max 5 MB each)
                    </label>
                    <input
                        id="project-gallery-images"
                        type="file"
                        name="gallery_images[]"
                        multiple
                        accept="image/jpeg,image/png,image/webp"
                        data-gallery-upload-input
                        class="mt-3 block w-full border border-[#333333] bg-[#111111] px-4 py-3 text-xs text-[#A3A3A3] file:mr-4 file:border-0 file:bg-[#333333] file:px-3.5 file:py-1.5 file:font-mono-meta file:text-[11px] file:uppercase file:text-[#F5F5F0] hover:file:bg-[#C6FF4D] hover:file:text-[#111111]"
                    >
                    <div data-gallery-upload-list class="mt-3 space-y-2"></div>
                    @error('gallery_images')
                        <p class="mt-1.5 font-mono-meta text-xs text-red-300">{{ $message }}</p>
                    @enderror
                    @error('gallery_images.*')
                        <p class="mt-1.5 font-mono-meta text-xs text-red-300">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>
    </div>

    <!-- Right Sidebar Column (4 cols) -->
    <div class="space-y-8 xl:col-span-4">
        <!-- Hosted Website & GitHub URLs -->
        <section class="border border-[#333333] bg-[#1A1A1A] p-6">
            <h2 class="border-b border-[#333333] pb-4 font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                05 / Hosted &amp; Source Links
            </h2>

            <div class="mt-5 space-y-5">
                <!-- 13. Live Website URL -->
                <div>
                    <label for="project-live-url" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        Live Website URL
                    </label>
                    <input
                        id="project-live-url"
                        type="url"
                        name="live_url"
                        value="{{ old('live_url', $project?->live_url) }}"
                        placeholder="https://your-hosted-website.com"
                        class="mt-2 w-full border {{ $errors->has('live_url') ? 'border-red-400' : 'border-[#333333]' }} bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] placeholder-[#A3A3A3]/50 focus:border-[#C6FF4D] focus:outline-none"
                    >
                    <p class="mt-1.5 font-mono-meta text-[10px] text-[#A3A3A3]">Must begin with https:// or http://</p>
                    @error('live_url')
                        <p class="mt-1.5 font-mono-meta text-xs text-red-300">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 14. GitHub URL -->
                <div>
                    <label for="project-github-url" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        GitHub Repository URL
                    </label>
                    <input
                        id="project-github-url"
                        type="url"
                        name="github_url"
                        value="{{ old('github_url', $project?->github_url) }}"
                        placeholder="https://github.com/username/repository"
                        class="mt-2 w-full border {{ $errors->has('github_url') ? 'border-red-400' : 'border-[#333333]' }} bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] placeholder-[#A3A3A3]/50 focus:border-[#C6FF4D] focus:outline-none"
                    >
                    @error('github_url')
                        <p class="mt-1.5 font-mono-meta text-xs text-red-300">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        <!-- Publishing & Ordering -->
        <section class="border border-[#333333] bg-[#1A1A1A] p-6">
            <h2 class="border-b border-[#333333] pb-4 font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                06 / Visibility &amp; Order
            </h2>

            <div class="mt-5 space-y-5">
                <div>
                    <label for="project-sort-order" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        Display Order (lower shows first)
                    </label>
                    <input
                        id="project-sort-order"
                        type="number"
                        name="sort_order"
                        min="0"
                        max="9999"
                        value="{{ old('sort_order', $project?->sort_order ?? ($nextOrder ?? 0)) }}"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 font-mono-meta text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <!-- 18. Published Checkbox -->
                <label class="flex cursor-pointer items-start gap-3 border border-[#333333] bg-[#111111] p-4 transition-colors hover:border-[#C6FF4D]/50">
                    <input
                        type="checkbox"
                        name="published"
                        value="1"
                        @checked(old('published', $project?->published ?? false))
                        class="mt-0.5 h-4 w-4 accent-[#C6FF4D]"
                    >
                    <span>
                        <span class="block font-display text-sm font-semibold text-[#F5F5F0]">Published</span>
                        <span class="mt-0.5 block text-xs text-[#A3A3A3]">Visible publicly on /projects, detail page, and sitemap.xml.</span>
                    </span>
                </label>

                <!-- 17. Featured Checkbox -->
                <label class="flex cursor-pointer items-start gap-3 border border-[#333333] bg-[#111111] p-4 transition-colors hover:border-sky-400/50">
                    <input
                        type="checkbox"
                        name="featured"
                        value="1"
                        @checked(old('featured', $project?->featured ?? false))
                        class="mt-0.5 h-4 w-4 accent-[#C6FF4D]"
                    >
                    <span>
                        <span class="block font-display text-sm font-semibold text-[#F5F5F0]">Featured on Homepage</span>
                        <span class="mt-0.5 block text-xs text-[#A3A3A3]">Appears in Selected Work on the homepage (requires Published).</span>
                    </span>
                </label>

                <div class="flex flex-col gap-3 pt-2">
                    <button
                        type="submit"
                        class="btn-editorial btn-editorial-primary w-full px-6 py-3.5 font-mono-meta text-xs font-semibold tracking-[0.16em] uppercase"
                    >
                        <span>{{ $submitLabel }}</span>
                    </button>

                    <a
                        href="{{ route('admin.projects.index') }}"
                        class="btn-editorial btn-editorial-outline w-full px-6 py-3 font-mono-meta text-xs tracking-[0.14em] uppercase"
                    >
                        <span>Cancel</span>
                    </a>
                </div>
            </div>
        </section>
    </div>
</div>
