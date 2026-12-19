@extends('layouts.admin', [
    'title' => 'Skills Management',
    'kicker' => 'Content Management / Stack & Disciplines',
    'heading' => 'Skills & Categories',
])

@section('content')
    <div class="grid grid-cols-1 gap-8 xl:grid-cols-12">
        <!-- Left Sidebar Forms: Create Category & Add Skill -->
        <div class="space-y-6 xl:col-span-4">
            <section class="border border-[#333333] bg-[#1A1A1A] p-6">
                <h2 class="border-b border-[#333333] pb-4 font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                    Create Skill Category
                </h2>

                <form method="POST" action="{{ route('admin.skills.categories.store') }}" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="cat-name" class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Category Name *</label>
                        <input
                            id="cat-name"
                            type="text"
                            name="name"
                            required
                            placeholder="e.g. Frontend, Backend, Database, Tools"
                            class="mt-1.5 w-full border border-[#333333] bg-[#111111] px-3.5 py-2.5 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="cat-summary" class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Short Summary</label>
                        <input
                            id="cat-summary"
                            type="text"
                            name="summary"
                            placeholder="Optional discipline summary..."
                            class="mt-1.5 w-full border border-[#333333] bg-[#111111] px-3.5 py-2.5 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="cat-order" class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Display Order</label>
                        <input
                            id="cat-order"
                            type="number"
                            min="0"
                            name="sort_order"
                            value="{{ $categories->count() + 1 }}"
                            class="mt-1.5 w-full border border-[#333333] bg-[#111111] px-3.5 py-2.5 font-mono-meta text-xs text-[#F5F5F0]"
                        >
                    </div>

                    <label class="flex items-center gap-2 text-xs text-[#F5F5F0]">
                        <input type="checkbox" name="is_active" value="1" checked class="accent-[#C6FF4D]">
                        <span>Active</span>
                    </label>

                    <button type="submit" class="btn-editorial btn-editorial-primary w-full px-5 py-3 font-mono-meta text-xs font-semibold tracking-[0.14em] uppercase">
                        + Create Category
                    </button>
                </form>
            </section>

            @if ($categories->isNotEmpty())
                <section class="border border-[#333333] bg-[#1A1A1A] p-6">
                    <h2 class="border-b border-[#333333] pb-4 font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                        Add Skill
                    </h2>

                    <form method="POST" action="{{ route('admin.skills.store') }}" class="mt-5 space-y-4">
                        @csrf
                        <div>
                            <label for="skill-category" class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Category *</label>
                            <select
                                id="skill-category"
                                name="skill_category_id"
                                required
                                class="mt-1.5 w-full border border-[#333333] bg-[#111111] px-3.5 py-2.5 text-sm text-[#F5F5F0]"
                            >
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="skill-name" class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Technology / Skill Name *</label>
                            <input
                                id="skill-name"
                                type="text"
                                name="name"
                                required
                                placeholder="e.g. Laravel, Tailwind CSS, MySQL"
                                class="mt-1.5 w-full border border-[#333333] bg-[#111111] px-3.5 py-2.5 text-sm text-[#F5F5F0]"
                            >
                        </div>

                        <div>
                            <label for="skill-note" class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Concise Focus Note (Optional)</label>
                            <input
                                id="skill-note"
                                type="text"
                                name="note"
                                placeholder="e.g. MVC architecture, routing & validation"
                                class="mt-1.5 w-full border border-[#333333] bg-[#111111] px-3.5 py-2.5 text-sm text-[#F5F5F0]"
                            >
                        </div>

                        <label class="flex items-center gap-2 text-xs text-[#F5F5F0]">
                            <input type="checkbox" name="is_active" value="1" checked class="accent-[#C6FF4D]">
                            <span>Enabled on public site</span>
                        </label>

                        <button type="submit" class="btn-editorial btn-editorial-outline w-full px-5 py-3 font-mono-meta text-xs tracking-[0.14em] uppercase">
                            + Add Skill
                        </button>
                    </form>
                </section>
            @endif
        </div>

        <!-- Right Column: Manage Categories & Skills -->
        <div class="space-y-6 xl:col-span-8">
            @if ($categories->isEmpty())
                <div class="border border-[#333333] bg-[#1A1A1A] p-12 text-center">
                    <p class="font-display text-xl font-semibold text-[#F5F5F0]">No skill categories yet.</p>
                    <p class="mt-2 text-sm text-[#A3A3A3]">Create categories like Frontend, Backend, Database, and Tools, then add only your real technologies.</p>
                </div>
            @else
                @foreach ($categories as $category)
                    <section class="border border-[#333333] bg-[#1A1A1A] p-6">
                        <!-- Category Header Editor -->
                        <form method="POST" action="{{ route('admin.skills.categories.update', $category) }}" class="grid grid-cols-1 gap-3 border-b border-[#333333] pb-5 sm:grid-cols-12">
                            @csrf
                            @method('PUT')

                            <div class="sm:col-span-3">
                                <label class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Category</label>
                                <input type="text" name="name" value="{{ $category->name }}" required class="mt-1 w-full border border-[#333333] bg-[#111111] px-3 py-2 font-display text-sm font-semibold text-[#F5F5F0]">
                            </div>

                            <div class="sm:col-span-5">
                                <label class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Summary</label>
                                <input type="text" name="summary" value="{{ $category->summary }}" class="mt-1 w-full border border-[#333333] bg-[#111111] px-3 py-2 text-xs text-[#F5F5F0]">
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block font-mono-meta text-[10px] uppercase text-[#A3A3A3]">Order</label>
                                <input type="number" min="0" name="sort_order" value="{{ $category->sort_order }}" class="mt-1 w-full border border-[#333333] bg-[#111111] px-2.5 py-2 font-mono-meta text-xs text-[#F5F5F0]">
                            </div>

                            <div class="flex items-end justify-between gap-2 sm:col-span-2">
                                <label class="inline-flex items-center gap-1.5 text-[11px] text-[#F5F5F0]">
                                    <input type="checkbox" name="is_active" value="1" @checked($category->is_active) class="accent-[#C6FF4D]">
                                    <span>On</span>
                                </label>
                                <button type="submit" class="border border-[#C6FF4D] bg-[#C6FF4D]/10 px-2.5 py-2 font-mono-meta text-[10px] uppercase text-[#C6FF4D]">
                                    Save
                                </button>
                            </div>
                        </form>

                        <!-- Skills inside Category -->
                        <div class="mt-4 space-y-3">
                            @forelse ($category->skills as $skill)
                                <div class="border border-[#333333] bg-[#111111] p-3.5">
                                    <form method="POST" action="{{ route('admin.skills.update', $skill) }}" class="grid grid-cols-1 gap-2.5 sm:grid-cols-12 sm:items-end">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="skill_category_id" value="{{ $category->id }}">

                                        <div class="sm:col-span-3">
                                            <label class="block font-mono-meta text-[9px] uppercase text-[#A3A3A3]">Skill</label>
                                            <input type="text" name="name" value="{{ $skill->name }}" required class="mt-1 w-full border border-[#333333] bg-[#1A1A1A] px-2.5 py-1.5 text-xs text-[#F5F5F0]">
                                        </div>

                                        <div class="sm:col-span-5">
                                            <label class="block font-mono-meta text-[9px] uppercase text-[#A3A3A3]">Focus Note</label>
                                            <input type="text" name="note" value="{{ $skill->note }}" class="mt-1 w-full border border-[#333333] bg-[#1A1A1A] px-2.5 py-1.5 text-xs text-[#F5F5F0]">
                                        </div>

                                        <div class="sm:col-span-2">
                                            <label class="block font-mono-meta text-[9px] uppercase text-[#A3A3A3]">Order</label>
                                            <input type="number" min="0" name="sort_order" value="{{ $skill->sort_order }}" class="mt-1 w-full border border-[#333333] bg-[#1A1A1A] px-2 py-1.5 font-mono-meta text-xs text-[#F5F5F0]">
                                        </div>

                                        <div class="flex items-center justify-between gap-2 sm:col-span-2">
                                            <label class="inline-flex items-center gap-1 text-[11px] text-[#F5F5F0]">
                                                <input type="checkbox" name="is_active" value="1" @checked($skill->is_active) class="accent-[#C6FF4D]">
                                                <span>On</span>
                                            </label>
                                            <button type="submit" class="border border-[#333333] px-2 py-1.5 font-mono-meta text-[10px] uppercase text-[#C6FF4D] hover:border-[#C6FF4D]">
                                                Save
                                            </button>
                                        </div>
                                    </form>

                                    <div class="mt-2.5 flex items-center justify-between border-t border-[#333333]/60 pt-2 font-mono-meta text-[10px]">
                                        <form method="POST" action="{{ route('admin.skills.toggle', $skill) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="{{ $skill->is_active ? 'text-[#C6FF4D]' : 'text-[#A3A3A3]' }}">
                                                {{ $skill->is_active ? 'ENABLED (Click to Disable)' : 'DISABLED (Click to Enable)' }}
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.skills.destroy', $skill) }}" data-confirm-delete="Delete skill '{{ $skill->name }}'?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="uppercase text-red-300/80 hover:text-red-300">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p class="py-3 font-mono-meta text-xs text-[#A3A3A3]">No skills in this category yet.</p>
                            @endforelse
                        </div>

                        <div class="mt-4 flex justify-end border-t border-[#333333]/80 pt-3">
                            <form method="POST" action="{{ route('admin.skills.categories.destroy', $category) }}" data-confirm-delete="Delete category '{{ $category->name }}' and ALL skills inside it?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-mono-meta text-[10px] uppercase text-red-300/80 hover:text-red-300">
                                    Delete Category
                                </button>
                            </form>
                        </div>
                    </section>
                @endforeach
            @endif
        </div>
    </div>
@endsection
