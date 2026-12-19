@props([
    'label' => null,
    'path' => null,
    'aspect' => 'aspect-[16/10]',
    'index' => '01',
])

<!-- Neutral architectural fallback frame (no placeholder instructions or fake imagery) -->
<div {{ $attributes->merge(['class' => "relative overflow-hidden border border-[#333333] bg-[#1A1A1A] {$aspect}"]) }}>
    <div aria-hidden="true" class="editorial-grid-bg absolute inset-0 opacity-70"></div>

    <span aria-hidden="true" class="absolute top-3 left-3 h-4 w-4 border-t border-l border-[#C6FF4D]/50"></span>
    <span aria-hidden="true" class="absolute top-3 right-3 h-4 w-4 border-t border-r border-[#333333]"></span>
    <span aria-hidden="true" class="absolute bottom-3 left-3 h-4 w-4 border-b border-l border-[#333333]"></span>
    <span aria-hidden="true" class="absolute bottom-3 right-3 h-4 w-4 border-b border-r border-[#C6FF4D]/50"></span>

    <div class="project-media-inner relative flex h-full w-full flex-col justify-between p-6 sm:p-8">
        <div class="flex items-center justify-between font-mono-meta text-[10px] tracking-[0.18em] uppercase text-[#A3A3A3]/70">
            <span>{{ $index }}</span>
            <span class="h-px w-10 bg-[#333333]"></span>
        </div>

        @if ($label)
            <div class="my-auto py-4">
                <p class="font-display text-xl font-semibold tracking-tight text-[#F5F5F0]/85 sm:text-2xl">
                    {{ $label }}
                </p>
            </div>
        @endif

        <div class="h-px w-full bg-[#333333]/60" aria-hidden="true"></div>
    </div>
</div>
