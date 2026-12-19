@extends('layouts.app', [
    'title' => $pageSeo['title'] ?? ($pages['nav_contact_label'] ?? 'Contact'),
    'description' => $pageSeo['description'] ?? ($contact['description'] ?? null),
])

@section('content')
    <section aria-labelledby="contact-page-heading" class="bg-[#111111] pt-14 pb-24 sm:pt-20 sm:pb-32">
        <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
            <!-- Header Strip -->
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#333333] pb-6 font-mono-meta text-[11px] tracking-[0.18em] uppercase" data-hero-fade>
                <span class="text-[#C6FF4D]">CONTACT / DIRECT</span>
                @if (! empty($contact['availability']))
                    <span class="text-[#A3A3A3]">{{ $contact['availability'] }}</span>
                @endif
            </div>

            <div class="mt-12 grid grid-cols-1 gap-14 lg:grid-cols-12 lg:gap-16">
                <!-- Left Column: Direct Details & Active Social Links -->
                <div class="space-y-10 lg:col-span-5">
                    <div>
                        <h1 id="contact-page-heading" class="page-display-title uppercase text-[#F5F5F0]" data-hero-line>
                            {{ $contact['cta_heading'] ?? "LET'S BUILD SOMETHING." }}
                        </h1>

                        @if (! empty($contact['description']))
                            <p class="mt-6 text-base leading-relaxed text-[#A3A3A3]" data-hero-fade>
                                {{ $contact['description'] }}
                            </p>
                        @endif
                    </div>

                    @if (! empty($contact['image_url']))
                        <div class="overflow-hidden border border-[#333333] bg-[#1A1A1A]" data-reveal>
                            <img src="{{ $contact['image_url'] }}" alt="Contact visual" class="aspect-[16/10] w-full object-cover">
                        </div>
                    @endif

                    <!-- Public Email Card (Shown ONLY when configured) -->
                    @if (! empty($contact['public_email']))
                        <div class="border border-[#333333] bg-[#1A1A1A] p-6 sm:p-8" data-reveal>
                            <span class="font-mono-meta text-[10px] tracking-[0.18em] uppercase text-[#A3A3A3]">Email Address</span>

                            <p class="mt-3 break-all font-display text-xl font-semibold text-[#F5F5F0] sm:text-2xl">
                                <a href="mailto:{{ $contact['public_email'] }}" class="transition-colors hover:text-[#C6FF4D]">
                                    {{ $contact['public_email'] }}
                                </a>
                            </p>

                            <div class="mt-4 flex items-center gap-3">
                                <button
                                    type="button"
                                    data-copy-email="{{ $contact['public_email'] }}"
                                    data-cursor-interactive
                                    class="border border-[#333333] bg-[#111111] px-3.5 py-2 font-mono-meta text-[11px] tracking-[0.14em] uppercase text-[#F5F5F0] transition-colors hover:border-[#C6FF4D] hover:text-[#C6FF4D]"
                                >
                                    Copy Email
                                </button>
                                <span data-copy-feedback role="status" aria-live="polite" class="font-mono-meta text-[11px] text-[#C6FF4D]"></span>
                            </div>
                        </div>
                    @endif

                    <!-- Active Social Links (Shown ONLY when active links exist) -->
                    @if (count($socials) > 0)
                        <div class="border-t border-[#333333] pt-8" data-reveal>
                            <h2 class="font-mono-meta text-[11px] tracking-[0.18em] uppercase text-[#A3A3A3]">
                                Social &amp; Code Profiles
                            </h2>

                            <ul class="mt-5 divide-y divide-[#333333] border-b border-[#333333]">
                                @foreach ($socials as $social)
                                    <li class="py-4">
                                        <a
                                            href="{{ $social['url'] }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            data-cursor-interactive
                                            class="group flex items-center justify-between gap-4"
                                        >
                                            <div>
                                                <p class="font-display text-lg font-medium text-[#F5F5F0] transition-colors group-hover:text-[#C6FF4D]">
                                                    {{ $social['label'] }}
                                                </p>
                                                @if (! empty($social['handle']))
                                                    <p class="font-mono-meta text-xs text-[#A3A3A3]">{{ $social['handle'] }}</p>
                                                @endif
                                            </div>
                                            <span aria-hidden="true" class="font-mono-meta text-sm text-[#A3A3A3] transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-[#C6FF4D]">
                                                &nearr;
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <!-- Right Column: Validated Contact Form -->
                <div class="lg:col-span-7" data-reveal>
                    @if ($contact['form_enabled'])
                        <div class="border border-[#333333] bg-[#1A1A1A] p-6 sm:p-10 lg:p-12">
                            <div class="border-b border-[#333333] pb-6">
                                <p class="font-mono-meta text-[11px] tracking-[0.18em] uppercase text-[#C6FF4D]">Send a Message</p>
                                <p class="mt-2 text-sm text-[#A3A3A3]">All fields below are required.</p>
                            </div>

                            @if (session('contact_status') === 'sent')
                                <div
                                    role="status"
                                    aria-live="polite"
                                    class="mt-6 border border-[#C6FF4D] bg-[#C6FF4D]/10 p-5 text-sm text-[#F5F5F0]"
                                >
                                    <p class="font-mono-meta text-xs tracking-[0.14em] uppercase text-[#C6FF4D]">Message Sent</p>
                                    <p class="mt-1.5">{{ session('contact_message') }}</p>
                                </div>
                            @elseif (session('contact_status') === 'unavailable')
                                <div
                                    role="status"
                                    aria-live="polite"
                                    class="mt-6 border border-[#333333] bg-[#111111] p-5 text-sm text-[#F5F5F0]"
                                >
                                    <p class="font-mono-meta text-xs tracking-[0.14em] uppercase text-[#A3A3A3]">Form Temporarily Unavailable</p>
                                    <p class="mt-1.5 text-[#F5F5F0]/90">{{ session('contact_message') }}</p>
                                </div>
                            @endif

                            @if ($errors->has('form'))
                                <div role="alert" class="mt-6 border border-red-500/70 bg-red-500/10 p-5 text-sm text-red-200">
                                    {{ $errors->first('form') }}
                                </div>
                            @endif

                            <form
                                method="POST"
                                action="{{ route('contact.store') }}"
                                novalidate
                                data-contact-form
                                class="mt-8 space-y-6"
                            >
                                @csrf

                                <!-- Honeypot Spam Protection -->
                                <div class="hp-field" aria-hidden="true">
                                    <label for="contact-website">Leave this field empty</label>
                                    <input id="contact-website" type="text" name="website" value="" tabindex="-1" autocomplete="off">
                                </div>

                                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                    <div>
                                        <label for="contact-name" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Name</label>
                                        <input
                                            id="contact-name"
                                            type="text"
                                            name="name"
                                            value="{{ old('name') }}"
                                            required
                                            autocomplete="name"
                                            aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                                            @if ($errors->has('name')) aria-describedby="contact-name-error" @endif
                                            placeholder="Your name"
                                            class="mt-2.5 w-full border {{ $errors->has('name') ? 'border-red-400' : 'border-[#333333]' }} bg-[#111111] px-4 py-3.5 text-sm text-[#F5F5F0] placeholder-[#A3A3A3]/50 transition-colors focus:border-[#C6FF4D] focus:outline-none"
                                        >
                                        @error('name')
                                            <p id="contact-name-error" role="alert" class="mt-2 font-mono-meta text-xs text-red-300">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="contact-email" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Email</label>
                                        <input
                                            id="contact-email"
                                            type="email"
                                            name="email"
                                            value="{{ old('email') }}"
                                            required
                                            autocomplete="email"
                                            aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                                            @if ($errors->has('email')) aria-describedby="contact-email-error" @endif
                                            placeholder="you@example.com"
                                            class="mt-2.5 w-full border {{ $errors->has('email') ? 'border-red-400' : 'border-[#333333]' }} bg-[#111111] px-4 py-3.5 text-sm text-[#F5F5F0] placeholder-[#A3A3A3]/50 transition-colors focus:border-[#C6FF4D] focus:outline-none"
                                        >
                                        @error('email')
                                            <p id="contact-email-error" role="alert" class="mt-2 font-mono-meta text-xs text-red-300">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div>
                                    <label for="contact-subject" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Subject</label>
                                    <input
                                        id="contact-subject"
                                        type="text"
                                        name="subject"
                                        value="{{ old('subject') }}"
                                        required
                                        aria-invalid="{{ $errors->has('subject') ? 'true' : 'false' }}"
                                        @if ($errors->has('subject')) aria-describedby="contact-subject-error" @endif
                                        placeholder="Project inquiry, collaboration, or question"
                                        class="mt-2.5 w-full border {{ $errors->has('subject') ? 'border-red-400' : 'border-[#333333]' }} bg-[#111111] px-4 py-3.5 text-sm text-[#F5F5F0] placeholder-[#A3A3A3]/50 transition-colors focus:border-[#C6FF4D] focus:outline-none"
                                    >
                                    @error('subject')
                                        <p id="contact-subject-error" role="alert" class="mt-2 font-mono-meta text-xs text-red-300">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="contact-message" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Message</label>
                                    <textarea
                                        id="contact-message"
                                        name="message"
                                        rows="6"
                                        required
                                        aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}"
                                        @if ($errors->has('message')) aria-describedby="contact-message-error" @endif
                                        placeholder="Share the details of what you are looking to build or discuss..."
                                        class="mt-2.5 w-full resize-y border {{ $errors->has('message') ? 'border-red-400' : 'border-[#333333]' }} bg-[#111111] px-4 py-3.5 text-sm leading-relaxed text-[#F5F5F0] placeholder-[#A3A3A3]/50 transition-colors focus:border-[#C6FF4D] focus:outline-none"
                                    >{{ old('message') }}</textarea>
                                    @error('message')
                                        <p id="contact-message-error" role="alert" class="mt-2 font-mono-meta text-xs text-red-300">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="pt-2">
                                    <button
                                        type="submit"
                                        data-magnetic
                                        data-cursor-interactive
                                        data-contact-submit
                                        class="btn-editorial btn-editorial-primary px-8 py-4 font-mono-meta text-xs font-semibold tracking-[0.16em] uppercase"
                                    >
                                        <span data-submit-label>Send Message</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    @else
                        <div class="border border-[#333333] bg-[#1A1A1A] p-8 sm:p-12">
                            <p class="font-mono-meta text-[11px] tracking-[0.18em] uppercase text-[#A3A3A3]">Direct Inquiries</p>
                            <p class="mt-3 font-display text-2xl font-semibold text-[#F5F5F0]">
                                The online contact form is currently closed.
                            </p>
                            @if (! empty($contact['public_email']))
                                <p class="mt-4 text-sm text-[#A3A3A3]">
                                    You can still reach out directly at
                                    <a href="mailto:{{ $contact['public_email'] }}" class="text-[#C6FF4D] underline">{{ $contact['public_email'] }}</a>.
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
