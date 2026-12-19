@php
    $profile = $siteProfile ?? [];
    $pages = $sitePages ?? [];
    $aboutVisible = ($siteAbout['is_visible'] ?? true) === true;
    $socials = $siteSocials ?? [];

    $fullName = $profile['full_name'] ?? null;
    $wordmark = $profile['wordmark'] ?? 'PORTFOLIO';
    $title = $profile['title'] ?? 'Full-stack Web Developer';
    $publicEmail = $profile['public_email'] ?? null;
    $location = $profile['location'] ?? null;
    $resumeDownloadUrl = $profile['resume_download_url'] ?? null;
    $footerText = $pages['footer_text'] ?? ($profile['short_intro'] ?? null);
@endphp

<footer data-footer-reveal class="relative border-t border-[#333333] bg-[#111111]">
    <div class="mx-auto max-w-[1440px] px-5 pt-16 pb-10 sm:px-8 lg:px-12 lg:pt-24">
        <div class="grid grid-cols-1 gap-12 border-b border-[#333333] pb-14 md:grid-cols-12">
            <!-- Positioning -->
            <div class="md:col-span-5">
                <p class="font-mono-meta text-[11px] tracking-[0.18em] uppercase text-[#C6FF4D]">
                    {{ $title }}
                </p>

                @if ($footerText)
                    <p class="mt-4 max-w-md text-sm leading-relaxed text-[#A3A3A3]">
                        {{ $footerText }}
                    </p>
                @endif

                @if ($location)
                    <p class="mt-6 font-mono-meta text-xs text-[#A3A3A3]">
                        Location: <span class="text-[#F5F5F0]">{{ $location }}</span>
                    </p>
                @endif
            </div>

            <!-- Navigation -->
            <div class="md:col-span-3">
                <h2 class="font-mono-meta text-[11px] tracking-[0.18em] uppercase text-[#A3A3A3]">Navigation</h2>
                <ul class="mt-4 space-y-3 text-sm">
                    <li>
                        <a href="{{ route('home') }}" data-cursor-interactive class="text-[#F5F5F0] transition-colors hover:text-[#C6FF4D]">
                            {{ $pages['nav_home_label'] ?? 'Home' }}
                        </a>
                    </li>
                    @if ($aboutVisible)
                        <li>
                            <a href="{{ route('about') }}" data-cursor-interactive class="text-[#F5F5F0] transition-colors hover:text-[#C6FF4D]">
                                {{ $pages['nav_about_label'] ?? 'About' }}
                            </a>
                        </li>
                    @endif
                    <li>
                        <a href="{{ route('projects.index') }}" data-cursor-interactive class="text-[#F5F5F0] transition-colors hover:text-[#C6FF4D]">
                            {{ $pages['nav_work_label'] ?? 'Work' }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact.create') }}" data-cursor-interactive class="text-[#F5F5F0] transition-colors hover:text-[#C6FF4D]">
                            {{ $pages['nav_contact_label'] ?? 'Contact' }}
                        </a>
                    </li>
                    @if ($resumeDownloadUrl)
                        <li>
                            <a href="{{ $resumeDownloadUrl }}" target="_blank" rel="noopener noreferrer" data-cursor-interactive class="text-[#C6FF4D] transition-opacity hover:opacity-80">
                                Resume &nearr;
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

            <!-- Direct & Socials (Only rendered when real links/email exist) -->
            <div class="md:col-span-4">
                @if ($publicEmail || count($socials) > 0)
                    <h2 class="font-mono-meta text-[11px] tracking-[0.18em] uppercase text-[#A3A3A3]">Connect</h2>
                    <div class="mt-4 space-y-3 text-sm">
                        @if ($publicEmail)
                            <div>
                                <a href="mailto:{{ $publicEmail }}" data-cursor-interactive class="text-[#F5F5F0] transition-colors hover:text-[#C6FF4D]">
                                    {{ $publicEmail }}
                                </a>
                            </div>
                        @endif

                        @if (count($socials) > 0)
                            <ul class="flex flex-wrap gap-x-5 gap-y-2 pt-2">
                                @foreach ($socials as $social)
                                    <li>
                                        <a
                                            href="{{ $social['url'] }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            data-cursor-interactive
                                            class="inline-flex items-center gap-1 text-[#A3A3A3] transition-colors hover:text-[#C6FF4D]"
                                        >
                                            <span>{{ $social['label'] }}</span>
                                            <span aria-hidden="true">&nearr;</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Oversized Architectural Footer Wordmark -->
        <div class="flex flex-col items-start justify-between gap-6 pt-10 sm:flex-row sm:items-end">
            <div>
                <p
                    aria-hidden="true"
                    class="font-display text-3xl font-bold tracking-[-0.04em] uppercase text-[#F5F5F0]/12 sm:text-5xl lg:text-6xl"
                >
                    {{ $wordmark }}
                </p>
                <p class="mt-3 font-mono-meta text-[11px] tracking-[0.12em] uppercase text-[#A3A3A3]">
                    &copy; {{ date('Y') }}@if ($fullName) {{ $fullName }}@endif. {{ $title }}.
                </p>
            </div>

            <button
                type="button"
                data-scroll-top
                data-cursor-interactive
                class="inline-flex items-center gap-2 border border-[#333333] px-4 py-2.5 font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3] transition-colors hover:border-[#C6FF4D] hover:text-[#C6FF4D]"
            >
                <span>Back to Top</span>
                <span aria-hidden="true">&uarr;</span>
            </button>
        </div>
    </div>
</footer>
