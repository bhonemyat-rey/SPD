@extends('layouts.admin', [
    'title' => 'Personal Profile',
    'kicker' => 'Content Management / Profile',
    'heading' => 'Personal Profile Settings',
])

@section('content')
    <form method="POST" action="{{ route('admin.settings.profile.update') }}" enctype="multipart/form-data" class="space-y-8" novalidate>
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-8 xl:grid-cols-12">
            <div class="space-y-6 border border-[#333333] bg-[#1A1A1A] p-6 sm:p-8 xl:col-span-8">
                <h2 class="border-b border-[#333333] pb-4 font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                    Identity &amp; Positioning
                </h2>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="full_name" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Full Name</label>
                        <input
                            id="full_name"
                            type="text"
                            name="full_name"
                            value="{{ old('full_name', $profile['full_name']) }}"
                            placeholder="Your full name"
                            class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="wordmark" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Navbar &amp; Footer Wordmark</label>
                        <input
                            id="wordmark"
                            type="text"
                            name="wordmark"
                            value="{{ old('wordmark', $profile['wordmark'] !== 'PORTFOLIO' ? $profile['wordmark'] : '') }}"
                            placeholder="e.g. REY DEV"
                            class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="title" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Professional Title *</label>
                        <input
                            id="title"
                            type="text"
                            name="title"
                            required
                            value="{{ old('title', $profile['title']) }}"
                            placeholder="Full-stack Web Developer"
                            class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="location" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Location</label>
                        <input
                            id="location"
                            type="text"
                            name="location"
                            value="{{ old('location', $profile['location']) }}"
                            placeholder="City, Country"
                            class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="availability" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Availability Status</label>
                        <input
                            id="availability"
                            type="text"
                            name="availability"
                            value="{{ old('availability', $profile['availability']) }}"
                            placeholder="Open to thoughtful web projects"
                            class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="public_email" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Public Contact Email</label>
                        <input
                            id="public_email"
                            type="email"
                            name="public_email"
                            value="{{ old('public_email', $profile['public_email']) }}"
                            placeholder="you@yourdomain.com"
                            class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                        >
                    </div>
                </div>

                <div>
                    <label for="short_intro" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Short Personal Introduction</label>
                    <textarea
                        id="short_intro"
                        name="short_intro"
                        rows="3"
                        placeholder="Concise introduction displayed in profile/footer contexts."
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm leading-relaxed text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >{{ old('short_intro', $profile['short_intro']) }}</textarea>
                </div>

                <x-admin-image-picker
                    label="Profile Image (Optional)"
                    file-field="profile_image_file"
                    select-field="profile_image_select"
                    remove-field="remove_profile_image"
                    :current-path="$profile['profile_image_path']"
                    :current-url="$profile['profile_image_url']"
                    :library-images="$libraryImages"
                />
            </div>

            <!-- Resume & Save Column -->
            <div class="space-y-6 xl:col-span-4">
                <div class="border border-[#333333] bg-[#1A1A1A] p-6">
                    <h2 class="border-b border-[#333333] pb-4 font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                        Optional Resume / CV
                    </h2>

                    <div class="mt-5 space-y-5">
                        <div>
                            <label for="resume_url" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">External Resume URL</label>
                            <input
                                id="resume_url"
                                type="url"
                                name="resume_url"
                                value="{{ old('resume_url', $profile['resume_url']) }}"
                                placeholder="https://..."
                                class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                            >
                        </div>

                        <div class="border-t border-[#333333] pt-5">
                            <label for="resume_pdf_file" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Or Upload Resume PDF (max 10 MB)</label>
                            @if ($profile['resume_file_path'])
                                <div class="mt-2 space-y-2 border border-[#333333] bg-[#111111] p-3">
                                    <a href="{{ $profile['resume_download_url'] }}" target="_blank" rel="noopener noreferrer" class="font-mono-meta text-xs text-[#C6FF4D] hover:underline">
                                        View Uploaded PDF &nearr;
                                    </a>
                                    <label class="flex items-center gap-2 text-xs text-red-300">
                                        <input type="checkbox" name="remove_resume_file" value="1" class="accent-red-400">
                                        <span>Remove uploaded PDF</span>
                                    </label>
                                </div>
                            @endif
                            <input
                                id="resume_pdf_file"
                                type="file"
                                name="resume_pdf_file"
                                accept="application/pdf"
                                class="mt-2 block w-full border border-[#333333] bg-[#111111] px-3 py-2 text-xs text-[#A3A3A3] file:mr-3 file:border-0 file:bg-[#333333] file:px-3 file:py-1 file:font-mono-meta file:text-[10px] file:uppercase file:text-[#F5F5F0]"
                            >
                        </div>
                    </div>
                </div>

                <div class="border border-[#333333] bg-[#1A1A1A] p-6">
                    <button
                        type="submit"
                        class="btn-editorial btn-editorial-primary w-full px-6 py-3.5 font-mono-meta text-xs font-semibold tracking-[0.16em] uppercase"
                    >
                        Save Profile Settings
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection
