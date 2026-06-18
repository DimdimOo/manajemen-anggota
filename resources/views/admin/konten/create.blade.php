@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white shadow-2xl rounded-xl">
    {{-- Header --}}
    <h1 class="text-3xl font-extrabold text-gray-900 border-b-4 border-indigo-500 pb-3 mb-8">
        <i class="fas fa-plus-circle text-indigo-600 mr-3"></i> Tambah Konten Baru
    </h1>

    {{-- Form Tambah Konten --}}
    <form action="{{ route('admin.konten.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        
        {{-- Input Judul --}}
        <div class="space-y-2">
            <label for="judul" class="block text-sm font-semibold text-gray-700">Judul Konten</label>
            <input type="text" name="judul" id="judul"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out placeholder-gray-400"
                placeholder="Masukkan judul konten..."
                value="{{ old('judul') }}" required>
            {{-- Penanganan Error Judul --}}
            @error('judul')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Input Gambar --}}
        <div class="space-y-2">
            <label for="gambar" class="block text-sm font-semibold text-gray-700">Pilih Gambar Utama</label>
            <input type="file" name="gambar" id="gambar"
                class="block w-full text-sm text-gray-500
                file:mr-4 file:py-2 file:px-4
                file:rounded-full file:border-0
                file:text-sm file:font-semibold
                file:bg-indigo-50 file:text-indigo-700
                hover:file:bg-indigo-100 cursor-pointer transition duration-150 ease-in-out
                "
                required>
            <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG, atau WEBP. Maksimum ukuran file 2MB.</p>
            {{-- Penanganan Error Gambar --}}
            @error('gambar')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Input Deskripsi --}}
        <div class="space-y-2">
            <label for="deskripsi" class="block text-sm font-semibold text-gray-700">Deskripsi/Isi Konten</label>
            <textarea name="deskripsi" id="deskripsi" rows="6"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out placeholder-gray-400"
                placeholder="Tulis deskripsi atau isi konten di sini..."
                required>{{ old('deskripsi') }}</textarea>
            {{-- Penanganan Error Deskripsi --}}
            @error('deskripsi')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex justify-end pt-4 border-t border-gray-100">
            <button type="submit"
                class="inline-flex items-center px-6 py-3 border border-transparent shadow-md text-base font-medium rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transform hover:scale-105 transition duration-300 ease-in-out">
                <i class="fas fa-paper-plane mr-2"></i> Simpan Konten
            </button>
        </div>
    </form>
</div>
@endsection
