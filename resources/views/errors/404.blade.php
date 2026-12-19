@extends('layouts.app', [
    'title' => 'Page Not Found',
    'description' => 'The requested page could not be found.',
])

@section('content')
    <section class="flex min-h-[70vh] items-center bg-[#111111] py-24">
        <div class="mx-auto w-full max-w-[1440px] px-5 sm:px-8 lg:px-12">
            <p class="font-mono-meta text-xs tracking-[0.2em] uppercase text-[#C6FF4D]">Error 404</p>
            <h1 class="page-display-title mt-5 uppercase text-[#F5F5F0]">
                PAGE NOT FOUND<span class="text-[#C6FF4D]">.</span>
            </h1>
            <p class="mt-6 max-w-xl text-base leading-relaxed text-[#A3A3A3]">
                The page or project you requested does not exist or is not currently published.
            </p>
            <div class="mt-10 flex flex-wrap gap-4">
                <a
                    href="{{ route('home') }}"
                    class="btn-editorial btn-editorial-primary px-6 py-3.5 font-mono-meta text-xs font-semibold tracking-[0.14em] uppercase"
                >
                    <span>Return Home</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
                <a
                    href="{{ route('projects.index') }}"
                    class="btn-editorial btn-editorial-outline px-6 py-3.5 font-mono-meta text-xs tracking-[0.14em] uppercase"
                >
                    <span>Browse Projects</span>
                </a>
            </div>
        </div>
    </section>
@endsection
