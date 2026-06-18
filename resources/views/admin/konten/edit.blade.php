@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white shadow-xl rounded-xl">
    {{-- Header --}}
    <h1 class="text-3xl font-bold text-gray-800 border-b pb-4 mb-6">
        <i class="fas fa-edit text-indigo-600 mr-2"></i> Edit Konten
    </h1>

    {{-- Form Edit Konten --}}
    <form action="{{ route('admin.konten.update', $konten->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Input Judul --}}
        <div class="space-y-2">
            <label for="judul" class="block text-sm font-medium text-gray-700">Judul</label>
            <input type="text" name="judul" id="judul"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out"
                value="{{ old('judul', $konten->judul) }}" required>
            {{-- Tambahkan penanganan error jika ada --}}
            @error('judul')
                <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Input Gambar --}}
        <div class="space-y-2">
            <label for="gambar" class="block text-sm font-medium text-gray-700">Gambar Saat Ini</label>
            <div class="flex items-center space-x-4">
                {{-- Tampilkan Gambar Saat Ini --}}
                <img src="{{ asset('storage/'.$konten->gambar) }}" alt="Gambar Konten"
                    class="w-32 h-32 object-cover rounded-lg border border-gray-200 shadow-sm">
                
                {{-- Input File Baru --}}
                <div class="flex-grow">
                    <input type="file" name="gambar" id="gambar"
                        class="block w-full text-sm text-gray-500
                        file:mr-4 file:py-2 file:px-4
                        file:rounded-full file:border-0
                        file:text-sm file:font-semibold
                        file:bg-indigo-50 file:text-indigo-700
                        hover:file:bg-indigo-100 cursor-pointer transition duration-150 ease-in-out
                        ">
                    <p class="mt-1 text-xs text-gray-500">Kosongkan jika tidak ingin mengganti gambar (Max 2MB)</p>
                </div>
            </div>
            @error('gambar')
                <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Input Deskripsi --}}
        <div class="space-y-2">
            <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" rows="6"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out"
            >{{ old('deskripsi', $konten->deskripsi) }}</textarea>
             @error('deskripsi')
                <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex justify-end space-x-3 pt-4 border-t">
            <a href="{{ route('admin.konten.index') }}"
                class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
            <button type="submit"
                class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                <i class="fas fa-save mr-2"></i> Update Konten
            </button>
        </div>
    </form>
</div>
@endsection