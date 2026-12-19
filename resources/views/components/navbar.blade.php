@php
    $profile = $siteProfile ?? [];
    $pages = $sitePages ?? [];
    $aboutVisible = ($siteAbout['is_visible'] ?? true) === true;
    $wordmark = $profile['wordmark'] ?? 'PORTFOLIO';

    $navItems = [
        ['label' => $pages['nav_home_label'] ?? 'Home', 'href' => route('home'), 'active' => request()->routeIs('home')],
    ];

    if ($aboutVisible) {
        $navItems[] = ['label' => $pages['nav_about_label'] ?? 'About', 'href' => route('about'), 'active' => request()->routeIs('about')];
    }

    $navItems[] = ['label' => $pages['nav_work_label'] ?? 'Work', 'href' => route('projects.index'), 'active' => request()->routeIs('projects.*')];
    $navItems[] = ['label' => $pages['nav_contact_label'] ?? 'Contact', 'href' => route('contact.create'), 'active' => request()->routeIs('contact.*')];
@endphp

<header
    id="site-header"
    data-site-header
    class="fixed inset-x-0 top-0 z-50 border-b border-[#333333]/60 bg-[#111111]/80 backdrop-blur-md transition-colors duration-300"
>
    <div class="mx-auto flex h-[4.5rem] max-w-[1440px] items-center justify-between px-5 sm:px-8 lg:px-12">
        <!-- Wordmark -->
        <a
            href="{{ route('home') }}"
            data-cursor-interactive
            class="group inline-flex items-center gap-3 font-display text-sm font-bold tracking-[0.14em] uppercase text-[#F5F5F0] transition-colors hover:text-[#C6FF4D]"
        >
            <span class="inline-block h-2.5 w-2.5 bg-[#C6FF4D] transition-transform duration-300 group-hover:rotate-45" aria-hidden="true"></span>
            <span>{{ $wordmark }}</span>
        </a>

        <!-- Desktop Navigation -->
        <nav aria-label="Primary Navigation" class="relative hidden items-center gap-8 md:flex" data-desktop-nav>
            @foreach ($navItems as $idx => $item)
                @php
                    $indexNum = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                @endphp
                <a
                    href="{{ $item['href'] }}"
                    data-nav-link
                    data-cursor-interactive
                    @if ($item['active']) aria-current="page" data-nav-active="true" @endif
                    class="group relative inline-flex items-baseline gap-1.5 py-2 text-xs font-medium tracking-[0.14em] uppercase transition-colors {{ $item['active'] ? 'text-[#F5F5F0]' : 'text-[#A3A3A3] hover:text-[#F5F5F0]' }}"
                >
                    <span class="font-mono-meta text-[10px] {{ $item['active'] ? 'text-[#C6FF4D]' : 'text-[#A3A3A3]/70 group-hover:text-[#C6FF4D]' }}">
                        {{ $indexNum }}
                    </span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
            <span
                aria-hidden="true"
                data-nav-indicator
                class="pointer-events-none absolute bottom-0 left-0 h-[2px] w-0 bg-[#C6FF4D] opacity-0 transition-all duration-300"
            ></span>
        </nav>

        <!-- Desktop Quick Action + Mobile Menu Toggle -->
        <div class="flex items-center gap-4">
            <a
                href="{{ route('contact.create') }}"
                data-magnetic
                data-cursor-interactive
                class="btn-editorial btn-editorial-outline hidden px-4 py-2 font-mono-meta text-[11px] tracking-[0.14em] uppercase md:inline-flex"
            >
                <span>{{ $pages['nav_contact_label'] ?? 'Contact' }}</span>
                <span aria-hidden="true" class="text-[#C6FF4D]">&nearr;</span>
            </a>

            <button
                type="button"
                id="mobile-menu-toggle"
                data-mobile-menu-toggle
                aria-expanded="false"
                aria-controls="mobile-menu-panel"
                aria-label="Toggle navigation menu"
                class="inline-flex h-11 items-center gap-2.5 border border-[#333333] bg-[#1A1A1A] px-4 font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#F5F5F0] transition-colors hover:border-[#C6FF4D] hover:text-[#C6FF4D] md:hidden"
            >
                <span data-mobile-toggle-label>Menu</span>
                <span class="flex flex-col gap-1" aria-hidden="true">
                    <span class="block h-[1.5px] w-4 bg-current transition-transform duration-300" data-burger-top></span>
                    <span class="block h-[1.5px] w-4 bg-current transition-transform duration-300" data-burger-bottom></span>
                </span>
            </button>
        </div>
    </div>
</header>

<!-- Full-Screen Editorial Mobile Menu -->
<div
    id="mobile-menu-panel"
    data-mobile-menu-panel
    aria-hidden="true"
    class="pointer-events-none fixed inset-0 z-40 flex flex-col justify-between bg-[#111111] px-6 pt-28 pb-10 opacity-0 transition-opacity duration-300 md:hidden"
>
    <nav aria-label="Mobile Navigation" class="flex flex-col border-t border-[#333333]">
        @foreach ($navItems as $idx => $item)
            <a
                href="{{ $item['href'] }}"
                @if ($item['active']) aria-current="page" @endif
                class="flex items-baseline justify-between border-b border-[#333333] py-6 font-display text-4xl font-semibold tracking-tight transition-colors {{ $item['active'] ? 'text-[#C6FF4D]' : 'text-[#F5F5F0] hover:text-[#C6FF4D]' }}"
            >
                <span>{{ $item['label'] }}</span>
                <span class="font-mono-meta text-xs tracking-[0.16em] text-[#A3A3A3]">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
            </a>
        @endforeach
    </nav>

    <div class="space-y-3 border-t border-[#333333] pt-6">
        <p class="font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
            {{ $profile['title'] ?? 'Full-stack Web Developer' }}
        </p>
        @if (! empty($profile['public_email']))
            <a href="mailto:{{ $profile['public_email'] }}" class="block text-sm text-[#F5F5F0] hover:text-[#C6FF4D]">
                {{ $profile['public_email'] }}
            </a>
        @endif
    </div>
</div>
