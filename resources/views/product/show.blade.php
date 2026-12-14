@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')
    <div class="mx-auto max-w-xl">
        <h1 class="mb-6 text-2xl font-semibold text-slate-950">Detail Produk</h1>

        <div class="rounded-xl border border-slate-200 bg-white p-6">
            <dl class="space-y-4">
                <div>
                    <dt class="text-sm text-slate-500">Nama</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $product->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Deskripsi</dt>
                    <dd class="mt-1 text-slate-800">{{ $product->description ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Harga</dt>
                    <dd class="mt-1 text-slate-800">Rp {{ number_format($product->price, 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Kategori</dt>
                    <dd class="mt-1 text-slate-800">{{ $product->category->name ?? '-' }}</dd>
                </div>
            </dl>

            <div class="mt-6 flex items-center gap-3">
                <a href="{{ route('products.edit', $product->id) }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Edit</a>
                <a href="{{ route('products.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Kembali</a>
            </div>
        </div>
    </div>
@endsection
