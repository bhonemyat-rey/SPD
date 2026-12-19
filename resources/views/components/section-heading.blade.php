@props([
    'index' => '01',
    'kicker' => '',
    'title' => '',
    'subtitle' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-6 border-b border-[#333333] pb-8 lg:flex-row lg:items-end lg:justify-between']) }} data-reveal>
    <div class="max-w-3xl">
        <div class="flex items-center gap-3 font-mono-meta text-[11px] tracking-[0.18em] uppercase">
            <span class="text-[#C6FF4D]">{{ $index }}</span>
            <span aria-hidden="true" class="h-px w-8 bg-[#333333]"></span>
            <span class="text-[#A3A3A3]">{{ $kicker }}</span>
        </div>

        <h2 class="section-display-title mt-4 text-[#F5F5F0]">
            {{ $title }}
        </h2>

        @if ($subtitle)
            <p class="mt-4 max-w-2xl text-base leading-relaxed text-[#A3A3A3]">
                {{ $subtitle }}
            </p>
        @endif
    </div>

    @if ($slot->isNotEmpty())
        <div class="shrink-0">
            {{ $slot }}
        </div>
    @endif
</div>
