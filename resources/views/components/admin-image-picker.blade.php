@props([
    'label',
    'fileField',
    'selectField',
    'removeField',
    'currentPath' => null,
    'currentUrl' => null,
    'libraryImages' => collect(),
    'accept' => 'image/jpeg,image/png,image/webp',
    'hint' => 'JPEG, PNG, or WebP up to 5 MB',
])

<div class="border border-[#333333] bg-[#111111] p-4">
    <p class="font-mono-meta text-[11px] tracking-[0.16em] uppercase text-[#A3A3A3]">{{ $label }}</p>

    @if ($currentUrl)
        <div class="mt-3 flex flex-col gap-4 border border-[#333333] bg-[#1A1A1A] p-3 sm:flex-row sm:items-center">
            <img src="{{ $currentUrl }}" alt="{{ $label }} preview" class="h-20 w-32 shrink-0 border border-[#333333] object-cover">
            <div class="min-w-0 space-y-2">
                <p class="truncate font-mono-meta text-[11px] text-[#A3A3A3]">{{ $currentPath }}</p>
                <label class="inline-flex items-center gap-2 text-xs text-red-300">
                    <input type="checkbox" name="{{ $removeField }}" value="1" class="accent-red-400">
                    <span>Remove current image</span>
                </label>
            </div>
        </div>
    @endif

    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
        <div>
            <label for="{{ $fileField }}" class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Upload New</label>
            <input
                id="{{ $fileField }}"
                type="file"
                name="{{ $fileField }}"
                accept="{{ $accept }}"
                class="mt-1.5 block w-full border border-[#333333] bg-[#1A1A1A] px-3 py-2 text-xs text-[#A3A3A3] file:mr-3 file:border-0 file:bg-[#C6FF4D] file:px-3 file:py-1 file:font-mono-meta file:text-[10px] file:font-semibold file:uppercase file:text-[#111111]"
            >
        </div>

        <div>
            <label for="{{ $selectField }}" class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Or Reuse From Media Library</label>
            <select
                id="{{ $selectField }}"
                name="{{ $selectField }}"
                class="mt-1.5 w-full border border-[#333333] bg-[#1A1A1A] px-3 py-2.5 text-xs text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
            >
                <option value="">Keep current / none</option>
                @foreach ($libraryImages as $libImage)
                    <option value="{{ $libImage->path }}" @selected($currentPath === $libImage->path)>
                        {{ $libImage->filename }} ({{ $libImage->humanSize() }})
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <p class="mt-2 font-mono-meta text-[10px] text-[#A3A3A3]/80">{{ $hint }}</p>
</div>
