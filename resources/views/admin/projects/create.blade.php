@extends('layouts.admin', [
    'title' => 'Add Project',
    'kicker' => '03 / New Entry',
    'heading' => 'Add Portfolio Project',
])

@section('header-actions')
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
        action="{{ route('admin.projects.store') }}"
        enctype="multipart/form-data"
        novalidate
    >
        @csrf

        @include('admin.projects._form', [
            'project' => null,
            'submitLabel' => 'Save Project',
        ])
    </form>
@endsection
