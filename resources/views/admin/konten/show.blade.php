@extends('layouts.app') {{-- atau layouts.app kalau belum punya layouts.admin --}}

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold mb-4">{{ $konten->judul }}</h1>

    <img src="{{ asset('storage/'.$konten->gambar) }}" 
         alt="{{ $konten->judul }}" 
         class="w-full h-64 object-cover rounded mb-4">

    <p class="text-gray-700 leading-relaxed">
        {{ $konten->deskripsi ?? 'Tidak ada deskripsi' }}
    </p>

    <div class="mt-6">
        <a href="{{ route('admin.konten.index') }}" 
           class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
            ← Kembali
        </a>
    </div>
</div>
@endsection
