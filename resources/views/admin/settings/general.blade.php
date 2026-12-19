@extends('layouts.admin', [
    'title' => 'General Settings',
    'kicker' => 'Configuration / General',
    'heading' => 'Navigation Labels & Footer Text',
])

@section('content')
    <form method="POST" action="{{ route('admin.settings.general.update') }}" class="max-w-3xl space-y-8" novalidate>
        @csrf
        @method('PUT')

        <section class="border border-[#333333] bg-[#1A1A1A] p-6 sm:p-8">
            <h2 class="border-b border-[#333333] pb-4 font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                Navigation Labels
            </h2>

            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label for="nav_home_label" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Home Link Label *</label>
                    <input
                        id="nav_home_label"
                        type="text"
                        name="nav_home_label"
                        required
                        value="{{ old('nav_home_label', $pages['nav_home_label']) }}"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="nav_about_label" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">About Link Label *</label>
                    <input
                        id="nav_about_label"
                        type="text"
                        name="nav_about_label"
                        required
                        value="{{ old('nav_about_label', $pages['nav_about_label']) }}"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="nav_work_label" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Work / Projects Label *</label>
                    <input
                        id="nav_work_label"
                        type="text"
                        name="nav_work_label"
                        required
                        value="{{ old('nav_work_label', $pages['nav_work_label']) }}"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="nav_contact_label" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Contact Link Label *</label>
                    <input
                        id="nav_contact_label"
                        type="text"
                        name="nav_contact_label"
                        required
                        value="{{ old('nav_contact_label', $pages['nav_contact_label']) }}"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>
            </div>
        </section>

        <section class="border border-[#333333] bg-[#1A1A1A] p-6 sm:p-8">
            <h2 class="border-b border-[#333333] pb-4 font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                Footer Copy
            </h2>

            <div class="mt-6">
                <label for="footer_text" class="block font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">Custom Footer Note (Optional)</label>
                <textarea
                    id="footer_text"
                    name="footer_text"
                    rows="3"
                    placeholder="Short editorial line shown in the site footer."
                    class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                >{{ old('footer_text', $pages['footer_text']) }}</textarea>
            </div>
        </section>

        <button
            type="submit"
            class="btn-editorial btn-editorial-primary px-8 py-3.5 font-mono-meta text-xs font-semibold tracking-[0.16em] uppercase"
        >
            Save General Settings
        </button>
    </form>
@endsection
