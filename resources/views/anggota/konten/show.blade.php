@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-xl">

        {{-- Judul Konten --}}
        <h1 class="text-4xl font-extrabold text-gray-900 mb-6 border-b-2 pb-2 border-indigo-500">
            {{ $konten->judul }}
        </h1>

        {{-- Gambar Konten --}}
        @if($konten->gambar)
        <div class="mb-8 overflow-hidden rounded-lg shadow-lg">
            <img 
                src="{{ asset('storage/'.$konten->gambar) }}" 
                alt="{{ $konten->judul }}" 
                class="w-full h-96 object-cover transition duration-500 ease-in-out transform hover:scale-105"
            >
        </div>
        @endif

        {{-- Deskripsi Konten --}}
        <div class="text-gray-700 leading-relaxed text-lg mb-10">
            {{-- Menggunakan `white-space: pre-wrap` jika deskripsi ingin mempertahankan format baris baru dari database --}}
            <p class="whitespace-pre-wrap">{{ $konten->deskripsi }}</p>
        </div>

        {{-- Tombol Kembali --}}
        <div class="mt-8 pt-6 border-t border-gray-200">
            <a href="{{ route('anggota.dashboard') }}" 
               class="inline-flex items-center px-4 py-2 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali ke daftar konten
            </a>
        </div>
    </div>
</div>
@endsection