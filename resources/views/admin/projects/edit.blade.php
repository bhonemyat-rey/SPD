@extends('layouts.admin', [
    'title' => 'Edit '.$project->title,
    'kicker' => 'Edit Project',
    'heading' => $project->title,
])

@section('header-actions')
    <a
        href="{{ route('admin.projects.preview', $project) }}"
        target="_blank"
        class="btn-editorial btn-editorial-outline px-4 py-2 font-mono-meta text-xs tracking-[0.14em] uppercase"
    >
        <span>Preview &nearr;</span>
    </a>

    <a
        href="{{ route('admin.projects.index') }}"
        class="btn-editorial btn-editorial-outline px-4 py-2 font-mono-meta text-xs tracking-[0.14em] uppercase"
    >
        <span>&larr; All Projects</span>
    </a>
@endsection

@section('content')
    <form
        method="POST"
        action="{{ route('admin.projects.update', $project) }}"
        enctype="multipart/form-data"
        novalidate
    >
        @csrf
        @method('PUT')

        @include('admin.projects._form', [
            'project' => $project,
            'submitLabel' => 'Update Project',
        ])
    </form>

    <!-- Danger Zone -->
    <div class="mt-10 border border-red-500/40 bg-[#1A1A1A] p-6 sm:p-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="font-mono-meta text-[11px] tracking-[0.16em] uppercase text-red-300">Danger Zone</p>
                <p class="mt-1 text-sm text-[#A3A3A3]">
                    Permanently delete this project and clean up its unused uploaded images.
                </p>
            </div>

            <form
                method="POST"
                action="{{ route('admin.projects.destroy', $project) }}"
                data-confirm-delete="Delete '{{ $project->title }}' and its unused uploaded screenshots? This cannot be undone."
            >
                @csrf
                @method('DELETE')
                <button
                    type="submit"
                    class="border border-red-400/70 bg-red-500/10 px-5 py-2.5 font-mono-meta text-xs tracking-[0.14em] uppercase text-red-200 transition-colors hover:bg-red-500/25"
                >
                    Delete Project
                </button>
            </form>
        </div>
    </div>
@endsection
