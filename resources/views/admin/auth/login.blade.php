<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-[#111111] text-[#F5F5F0]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#111111">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>Admin Login — Portfolio</title>

    @fonts

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="flex min-h-screen items-center justify-center bg-[#111111] px-5 py-12 text-[#F5F5F0] antialiased">
    <div class="w-full max-w-md">
        <div class="mb-8 flex items-center justify-between">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-mono-meta text-xs tracking-[0.16em] uppercase text-[#A3A3A3] transition-colors hover:text-[#C6FF4D]">
                <span aria-hidden="true">&larr;</span>
                <span>Back to Portfolio</span>
            </a>
            <span class="font-mono-meta text-[10px] tracking-[0.18em] uppercase text-[#C6FF4D]">Private Access</span>
        </div>

        <div class="border border-[#333333] bg-[#1A1A1A] p-8 sm:p-10">
            <div class="border-b border-[#333333] pb-6">
                <div class="flex items-center gap-2.5">
                    <span class="h-2.5 w-2.5 bg-[#C6FF4D]" aria-hidden="true"></span>
                    <p class="font-mono-meta text-[11px] tracking-[0.18em] uppercase text-[#A3A3A3]">Administrator Sign In</p>
                </div>
                <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-[#F5F5F0]">
                    Portfolio Dashboard
                </h1>
            </div>

            @if (session('status'))
                <div role="status" class="mt-6 border border-[#C6FF4D] bg-[#C6FF4D]/10 px-4 py-3 text-sm text-[#F5F5F0]">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mt-6 border border-red-500/70 bg-red-500/10 px-4 py-3 text-sm text-red-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-5" novalidate>
                @csrf

                <div>
                    <label for="admin-email" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        Email Address
                    </label>
                    <input
                        id="admin-email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        class="mt-2 w-full border {{ $errors->has('email') ? 'border-red-400' : 'border-[#333333]' }} bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] placeholder-[#A3A3A3]/50 focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="admin-password" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        Password
                    </label>
                    <input
                        id="admin-password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        class="mt-2 w-full border {{ $errors->has('password') ? 'border-red-400' : 'border-[#333333]' }} bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] placeholder-[#A3A3A3]/50 focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <label class="flex items-center gap-3 text-sm text-[#A3A3A3]">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        @checked(old('remember'))
                        class="h-4 w-4 border-[#333333] bg-[#111111] accent-[#C6FF4D]"
                    >
                    <span>Keep me signed in on this browser</span>
                </label>

                <button
                    type="submit"
                    class="btn-editorial btn-editorial-primary w-full px-6 py-3.5 font-mono-meta text-xs font-semibold tracking-[0.16em] uppercase"
                >
                    <span>Sign In</span>
                    <span aria-hidden="true">&rarr;</span>
                </button>
            </form>

            <p class="mt-6 border-t border-[#333333] pt-5 font-mono-meta text-[10px] leading-relaxed text-[#A3A3A3]">
                Public registration is disabled. Create administrator accounts via
                <code class="text-[#F5F5F0]">php artisan portfolio:admin:create</code>.
            </p>
        </div>
    </div>
</body>
</html>
