@extends('layouts.admin', [
    'title' => 'Media Library',
    'kicker' => 'Content Management / Assets',
    'heading' => 'Media Library',
])

@section('content')
    <!-- Upload & Search Row -->
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
        <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="border border-[#333333] bg-[#1A1A1A] p-6 xl:col-span-8">
            @csrf
            <h2 class="font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">Upload Asset</h2>
            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-12">
                <div class="sm:col-span-5">
                    <label for="media-file" class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Image / PDF / Favicon (max 5 MB) *</label>
                    <input
                        id="media-file"
                        type="file"
                        name="file"
                        required
                        accept="image/jpeg,image/png,image/webp,image/svg+xml,image/x-icon,application/pdf"
                        class="mt-1.5 block w-full border border-[#333333] bg-[#111111] px-3 py-2 text-xs text-[#A3A3A3] file:mr-3 file:border-0 file:bg-[#C6FF4D] file:px-3 file:py-1 file:font-mono-meta file:text-[10px] file:font-semibold file:uppercase file:text-[#111111]"
                    >
                </div>

                <div class="sm:col-span-4">
                    <label for="media-alt" class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Alt Text</label>
                    <input
                        id="media-alt"
                        type="text"
                        name="alt_text"
                        placeholder="Descriptive alt text"
                        class="mt-1.5 w-full border border-[#333333] bg-[#111111] px-3 py-2.5 text-xs text-[#F5F5F0]"
                    >
                </div>

                <div class="flex items-end sm:col-span-3">
                    <button type="submit" class="btn-editorial btn-editorial-primary w-full px-4 py-2.5 font-mono-meta text-xs font-semibold uppercase">
                        Upload
                    </button>
                </div>
            </div>
        </form>

        <form method="GET" action="{{ route('admin.media.index') }}" class="flex flex-col justify-between border border-[#333333] bg-[#1A1A1A] p-6 xl:col-span-4">
            <h2 class="font-mono-meta text-xs tracking-[0.18em] uppercase text-[#A3A3A3]">Search by Filename</h2>
            <div class="mt-4 flex gap-2">
                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="filename.webp..."
                    class="w-full border border-[#333333] bg-[#111111] px-3.5 py-2.5 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                >
                <button type="submit" class="border border-[#C6FF4D] bg-[#C6FF4D]/10 px-4 py-2.5 font-mono-meta text-xs uppercase text-[#C6FF4D]">
                    Find
                </button>
            </div>
        </form>
    </div>

    <!-- Media Grid -->
    <div class="mt-8">
        @if ($items->isEmpty())
            <div class="border border-[#333333] bg-[#1A1A1A] p-12 text-center">
                <p class="font-display text-xl font-semibold text-[#F5F5F0]">No media assets found.</p>
                <p class="mt-2 text-sm text-[#A3A3A3]">Upload images above or via Profile, Page Content, SEO, or Project forms.</p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($items as $item)
                    @php
                        $itemUrl = $storage->url($item->path);
                        $itemUsages = $usages[$item->id] ?? [];
                    @endphp
                    <article class="flex flex-col justify-between border border-[#333333] bg-[#1A1A1A]">
                        <div class="aspect-[16/10] overflow-hidden border-b border-[#333333] bg-[#111111]">
                            @if ($item->isImage() && $itemUrl)
                                <img src="{{ $itemUrl }}" alt="{{ $item->alt_text ?? $item->filename }}" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full flex-col items-center justify-center p-4 font-mono-meta text-xs text-[#A3A3A3]">
                                    <span class="uppercase text-[#C6FF4D]">{{ $item->mime_type }}</span>
                                    <span class="mt-1 truncate">{{ $item->filename }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col justify-between p-5">
                            <div>
                                <p class="truncate font-display text-sm font-semibold text-[#F5F5F0]" title="{{ $item->filename }}">{{ $item->filename }}</p>
                                <p class="mt-1 font-mono-meta text-[10px] text-[#A3A3A3]">
                                    {{ $item->humanSize() }}
                                    @if ($item->width && $item->height)
                                        &middot; {{ $item->width }}&times;{{ $item->height }}px
                                    @endif
                                    &middot; {{ strtoupper($item->disk) }}
                                </p>

                                @if ($itemUsages !== [])
                                    <div class="mt-3 border border-[#C6FF4D]/40 bg-[#C6FF4D]/5 p-2.5 font-mono-meta text-[10px] text-[#C6FF4D]">
                                        <p class="uppercase">In Use:</p>
                                        <ul class="mt-1 space-y-0.5 text-[#F5F5F0]/85">
                                            @foreach ($itemUsages as $usage)
                                                <li>&bull; {{ $usage }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <!-- Edit Alt Text & Replace File -->
                                <form method="POST" action="{{ route('admin.media.update', $item) }}" enctype="multipart/form-data" class="mt-4 space-y-2.5">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Alt Text</label>
                                        <input type="text" name="alt_text" value="{{ $item->alt_text }}" class="mt-1 w-full border border-[#333333] bg-[#111111] px-2.5 py-1.5 text-xs text-[#F5F5F0]">
                                    </div>
                                    <div>
                                        <label class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Replace File (Optional)</label>
                                        <input type="file" name="replace_file" class="mt-1 block w-full text-[11px] text-[#A3A3A3]">
                                    </div>
                                    <button type="submit" class="w-full border border-[#333333] bg-[#111111] px-3 py-2 font-mono-meta text-[10px] uppercase text-[#F5F5F0] hover:border-[#C6FF4D] hover:text-[#C6FF4D]">
                                        Save / Replace
                                    </button>
                                </form>
                            </div>

                            <div class="mt-4 flex items-center justify-between border-t border-[#333333] pt-3">
                                @if ($itemUrl)
                                    <a href="{{ $itemUrl }}" target="_blank" rel="noopener noreferrer" class="font-mono-meta text-[10px] uppercase text-[#A3A3A3] hover:text-[#C6FF4D]">
                                        Open &nearr;
                                    </a>
                                @else
                                    <span></span>
                                @endif

                                <form
                                    method="POST"
                                    action="{{ route('admin.media.destroy', $item) }}"
                                    data-confirm-delete="{{ $itemUsages !== [] ? 'This asset is currently referenced (' . implode(', ', $itemUsages) . '). Delete and detach it everywhere?' : 'Delete ' . $item->filename . ' permanently?' }}"
                                >
                                    @csrf
                                    @method('DELETE')
                                    @if ($itemUsages !== [])
                                        <input type="hidden" name="confirm_referenced" value="1">
                                    @endif
                                    <button type="submit" class="font-mono-meta text-[10px] uppercase text-red-300/80 hover:text-red-300">
                                        {{ $itemUsages !== [] ? 'Force Delete' : 'Delete' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($items->hasPages())
                <div class="mt-8">
                    {{ $items->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
