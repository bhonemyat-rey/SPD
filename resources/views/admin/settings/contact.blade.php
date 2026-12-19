@extends('layouts.admin', [
    'title' => 'Contact Settings',
    'kicker' => 'Configuration / Contact & Email',
    'heading' => 'Contact & Email Settings',
])

@section('content')
    <div class="grid grid-cols-1 gap-8 xl:grid-cols-12">
        <!-- Main Contact Configuration Form -->
        <form method="POST" action="{{ route('admin.settings.contact.update') }}" enctype="multipart/form-data" class="space-y-6 border border-[#333333] bg-[#1A1A1A] p-6 sm:p-8 xl:col-span-8" novalidate>
            @csrf
            @method('PUT')

            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#333333] pb-4">
                <h2 class="font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                    Contact Page &amp; Routing
                </h2>

                <label class="inline-flex cursor-pointer items-center gap-2.5 text-xs text-[#F5F5F0]">
                    <input
                        type="checkbox"
                        name="form_enabled"
                        value="1"
                        @checked(old('form_enabled', $contact['form_enabled']))
                        class="h-4 w-4 accent-[#C6FF4D]"
                    >
                    <span>Enable public contact form</span>
                </label>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label for="public_email" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        Public Contact Email
                    </label>
                    <input
                        id="public_email"
                        type="email"
                        name="public_email"
                        value="{{ old('public_email', $contact['public_email']) }}"
                        placeholder="Shown on the public Contact page & footer"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="recipient_email" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        Contact Form Recipient Email
                    </label>
                    <input
                        id="recipient_email"
                        type="email"
                        name="recipient_email"
                        value="{{ old('recipient_email', $contact['db_recipient_email'] ?? $contact['recipient_email']) }}"
                        placeholder="Private inbox receiving form submissions"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                    <p class="mt-1.5 font-mono-meta text-[10px] text-[#A3A3A3]">
                        Stored in database; falls back to PORTFOLIO_CONTACT_EMAIL env var when empty.
                    </p>
                </div>

                <div>
                    <label for="cta_heading" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        Contact CTA Heading
                    </label>
                    <input
                        id="cta_heading"
                        type="text"
                        name="cta_heading"
                        value="{{ old('cta_heading', $contact['cta_heading']) }}"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="availability" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                        Contact Availability Note
                    </label>
                    <input
                        id="availability"
                        type="text"
                        name="availability"
                        value="{{ old('availability', $contact['availability']) }}"
                        placeholder="e.g. Typically responds within 1–2 business days"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>
            </div>

            <div>
                <label for="description" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                    Contact Page Intro Description
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                >{{ old('description', $contact['description']) }}</textarea>
            </div>

            <div>
                <label for="success_message" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">
                    Success Message After Submission
                </label>
                <input
                    id="success_message"
                    type="text"
                    name="success_message"
                    value="{{ old('success_message', $contact['success_message']) }}"
                    class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                >
            </div>

            <x-admin-image-picker
                label="Contact Section Image (Optional)"
                file-field="contact_image_file"
                select-field="contact_image_select"
                remove-field="remove_contact_image"
                :current-path="$contact['image_path']"
                :current-url="$contact['image_url']"
                :library-images="$libraryImages"
            />

            <button
                type="submit"
                class="btn-editorial btn-editorial-primary px-8 py-3.5 font-mono-meta text-xs font-semibold tracking-[0.16em] uppercase"
            >
                Save Contact Settings
            </button>
        </form>

        <!-- Safe SMTP Infrastructure Diagnostics (Never exposes passwords) -->
        <div class="space-y-6 xl:col-span-4">
            <section class="border border-[#333333] bg-[#1A1A1A] p-6">
                <div class="flex items-center justify-between border-b border-[#333333] pb-4">
                    <h2 class="font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                        SMTP Delivery Status
                    </h2>
                    <span class="border px-2 py-0.5 font-mono-meta text-[10px] uppercase {{ $smtpStatus['operational'] ? 'border-[#C6FF4D] bg-[#C6FF4D]/10 text-[#C6FF4D]' : 'border-amber-400/60 bg-amber-400/10 text-amber-300' }}">
                        {{ $smtpStatus['operational'] ? 'Operational' : 'Not Ready' }}
                    </span>
                </div>

                <p class="mt-4 text-xs leading-relaxed text-[#A3A3A3]">
                    {{ $smtpStatus['message'] }}
                </p>

                <dl class="mt-5 space-y-3 border-t border-[#333333] pt-4 font-mono-meta text-xs">
                    <div class="flex justify-between gap-2">
                        <dt class="text-[#A3A3A3]">Mailer</dt>
                        <dd class="uppercase text-[#F5F5F0]">{{ $smtpStatus['mailer'] }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-[#A3A3A3]">SMTP Configured</dt>
                        <dd class="{{ $smtpStatus['smtp_configured'] ? 'text-[#C6FF4D]' : 'text-amber-300' }}">
                            {{ $smtpStatus['smtp_configured'] ? 'Yes' : 'No' }}
                        </dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-[#A3A3A3]">SMTP Host</dt>
                        <dd class="truncate text-[#F5F5F0]">{{ $smtpStatus['host'] ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-[#A3A3A3]">SMTP Port</dt>
                        <dd class="text-[#F5F5F0]">{{ $smtpStatus['port'] ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-[#A3A3A3]">From Address</dt>
                        <dd class="truncate text-[#F5F5F0]">{{ $smtpStatus['from_address'] ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-[#A3A3A3]">Recipient</dt>
                        <dd class="truncate text-[#F5F5F0]">{{ $smtpStatus['recipient_email'] ?? 'Not set' }}</dd>
                    </div>
                </dl>

                <p class="mt-5 border-t border-[#333333] pt-4 font-mono-meta text-[10px] leading-relaxed text-[#A3A3A3]">
                    For security, SMTP usernames and passwords are kept exclusively in environment variables (`MAIL_*`) and are never stored in the database or rendered in HTML.
                </p>

                @if ($smtpStatus['operational'])
                    <form method="POST" action="{{ route('admin.settings.contact.test-email') }}" class="mt-5">
                        @csrf
                        <button
                            type="submit"
                            class="btn-editorial btn-editorial-outline w-full px-4 py-3 font-mono-meta text-xs tracking-[0.14em] uppercase"
                        >
                            Send Test Email &rarr;
                        </button>
                    </form>
                @endif
            </section>
        </div>
    </div>
@endsection
