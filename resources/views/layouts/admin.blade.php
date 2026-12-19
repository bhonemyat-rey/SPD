<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-[#111111] text-[#F5F5F0]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#111111">
    <link rel="icon" type="image/svg+xml" href="{{ $siteSeo['favicon_url'] ?? asset('favicon.svg') }}">

    <title>{{ isset($title) ? $title.' — Admin | Portfolio' : 'Admin Dashboard | Portfolio' }}</title>

    @fonts

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-[#111111] text-[#F5F5F0] antialiased selection:bg-[#C6FF4D] selection:text-[#111111]">
    @php
        $navGroups = [
            'DASHBOARD' => [
                ['label' => 'Overview', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
            ],
            'CONTENT MANAGEMENT' => [
                ['label' => 'Profile', 'route' => 'admin.settings.profile', 'active' => request()->routeIs('admin.settings.profile')],
                ['label' => 'Page Content', 'route' => 'admin.settings.content', 'active' => request()->routeIs('admin.settings.content')],
                ['label' => 'Projects', 'route' => 'admin.projects.index', 'active' => request()->routeIs('admin.projects.*')],
                ['label' => 'Skills', 'route' => 'admin.skills.index', 'active' => request()->routeIs('admin.skills.*')],
                ['label' => 'Social Links', 'route' => 'admin.social-links.index', 'active' => request()->routeIs('admin.social-links.*')],
                ['label' => 'Media Library', 'route' => 'admin.media.index', 'active' => request()->routeIs('admin.media.*')],
            ],
            'CONFIGURATION' => [
                ['label' => 'Contact Settings', 'route' => 'admin.settings.contact', 'active' => request()->routeIs('admin.settings.contact*')],
                ['label' => 'SEO Settings', 'route' => 'admin.settings.seo', 'active' => request()->routeIs('admin.settings.seo*')],
                ['label' => 'General Settings', 'route' => 'admin.settings.general', 'active' => request()->routeIs('admin.settings.general*')],
            ],
            'ACCOUNT' => [
                ['label' => 'My Account', 'route' => 'admin.account.edit', 'active' => request()->routeIs('admin.account.*')],
            ],
        ];
    @endphp

    <div class="flex min-h-screen flex-col lg:flex-row">
        <!-- Sidebar Navigation -->
        <aside class="border-b border-[#333333] bg-[#161616] lg:sticky lg:top-0 lg:flex lg:h-screen lg:w-72 lg:shrink-0 lg:flex-col lg:justify-between lg:overflow-y-auto lg:border-r lg:border-b-0">
            <div>
                <div class="flex items-center justify-between border-b border-[#333333] px-6 py-5">
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2.5 font-display text-sm font-bold tracking-[0.14em] uppercase text-[#F5F5F0] hover:text-[#C6FF4D]">
                        <span class="h-2.5 w-2.5 bg-[#C6FF4D]" aria-hidden="true"></span>
                        <span>Portfolio Admin</span>
                    </a>

                    <button
                        type="button"
                        data-admin-sidebar-toggle
                        aria-expanded="false"
                        aria-controls="admin-nav-drawer"
                        class="border border-[#333333] px-3 py-1.5 font-mono-meta text-[10px] tracking-[0.16em] uppercase text-[#A3A3A3] hover:border-[#C6FF4D] hover:text-[#C6FF4D] lg:hidden"
                    >
                        Menu
                    </button>
                </div>

                <nav id="admin-nav-drawer" data-admin-nav-drawer aria-label="Admin Navigation" class="hidden space-y-6 p-4 lg:block">
                    @foreach ($navGroups as $groupLabel => $items)
                        <div>
                            <p class="px-3 pb-2 font-mono-meta text-[10px] tracking-[0.18em] uppercase text-[#A3A3A3]/70">
                                {{ $groupLabel }}
                            </p>
                            <div class="space-y-1">
                                @foreach ($items as $item)
                                    <a
                                        href="{{ route($item['route']) }}"
                                        @if ($item['active']) aria-current="page" @endif
                                        class="flex items-center justify-between border px-3.5 py-2.5 font-mono-meta text-[11px] tracking-[0.12em] uppercase transition-colors {{ $item['active'] ? 'border-[#C6FF4D] bg-[#C6FF4D]/10 text-[#C6FF4D]' : 'border-transparent text-[#A3A3A3] hover:border-[#333333] hover:bg-[#1A1A1A] hover:text-[#F5F5F0]' }}"
                                    >
                                        <span>{{ $item['label'] }}</span>
                                        @if ($item['active'])
                                            <span class="h-1.5 w-1.5 bg-[#C6FF4D]" aria-hidden="true"></span>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <!-- Logout & Public Site Shortcut inside Drawer -->
                    <div class="space-y-2 border-t border-[#333333] pt-4">
                        <a
                            href="{{ route('home') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex items-center justify-between border border-transparent px-3.5 py-2.5 font-mono-meta text-[11px] tracking-[0.12em] uppercase text-[#A3A3A3] transition-colors hover:border-[#333333] hover:bg-[#1A1A1A] hover:text-[#F5F5F0]"
                        >
                            <span>View Public Site</span>
                            <span aria-hidden="true">&nearr;</span>
                        </a>

                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="w-full border border-[#333333] bg-[#111111] px-3.5 py-2.5 text-left font-mono-meta text-[11px] tracking-[0.12em] uppercase text-[#A3A3A3] transition-colors hover:border-red-400/70 hover:text-red-300"
                            >
                                Logout
                            </button>
                        </form>
                    </div>
                </nav>
            </div>

            <!-- Signed-in Administrator Badge -->
            <div class="hidden border-t border-[#333333] px-5 py-4 lg:block">
                <p class="font-mono-meta text-[10px] tracking-[0.16em] uppercase text-[#A3A3A3]">Signed in</p>
                <p class="mt-1 truncate font-display text-sm font-semibold text-[#F5F5F0]">
                    {{ auth()->user()?->name }}
                </p>
                <p class="truncate font-mono-meta text-[11px] text-[#A3A3A3]">
                    {{ auth()->user()?->email }}
                </p>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="border-b border-[#333333] bg-[#111111] px-5 py-5 sm:px-8 lg:px-10">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        @isset($kicker)
                            <p class="font-mono-meta text-[10px] tracking-[0.18em] uppercase text-[#C6FF4D]">{{ $kicker }}</p>
                        @endisset
                        <h1 class="mt-1 font-display text-2xl font-semibold tracking-tight text-[#F5F5F0] sm:text-3xl">
                            {{ $heading ?? ($title ?? 'Dashboard') }}
                        </h1>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        @yield('header-actions')
                    </div>
                </div>
            </header>

            <main class="flex-1 px-5 py-8 sm:px-8 lg:px-10">
                @if (session('status'))
                    <div
                        role="status"
                        aria-live="polite"
                        class="mb-6 border border-[#C6FF4D] bg-[#C6FF4D]/10 px-5 py-4 text-sm text-[#F5F5F0]"
                    >
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div
                        role="alert"
                        class="mb-6 border border-red-500/70 bg-red-500/10 px-5 py-4 text-sm text-red-200"
                    >
                        <p class="font-mono-meta text-xs tracking-[0.14em] uppercase text-red-300">Please fix the following issues:</p>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
