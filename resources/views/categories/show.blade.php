@extends('layouts.app')

@section('title', 'Detail Kategori')

@section('content')
    <div class="mx-auto max-w-xl">
        <h1 class="mb-6 text-2xl font-semibold text-slate-950">Detail Kategori</h1>

        <div class="rounded-xl border border-slate-200 bg-white p-6">
            <dl>
                <dt class="text-sm text-slate-500">Nama Kategori</dt>
                <dd class="mt-1 font-medium text-slate-900">{{ $category->name }}</dd>
            </dl>

            <div class="mt-6 flex items-center gap-3">
                <a href="{{ route('categories.edit', $category->id) }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Edit</a>
                <a href="{{ route('categories.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Kembali</a>
            </div>
        </div>
    </div>
@endsection
