@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4 sm:p-6 lg:p-8">
    
    <div class="flex justify-between items-center mb-6 border-b pb-4">
        <h1 class="text-3xl font-bold text-gray-800">Manajemen Konten</h1>
        <a href="{{ route('admin.konten.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-300 ease-in-out">
            <i class="fas fa-plus-circle mr-2"></i> Tambah Konten Baru
        </a>
    </div>

    <div class="space-y-4">
        @forelse($kontens as $konten)
        <div class="bg-white shadow-lg rounded-xl overflow-hidden p-5 border border-gray-100">
            <div class="flex justify-between items-center">
                
                <div class="flex-grow mr-4">
                    <h5 class="text-xl font-semibold text-gray-900 mb-1">{{ $konten->judul }}</h5>
                    <p class="text-gray-500 text-sm">
                        {{ Str::limit($konten->deskripsi, 120) }}
                    </p>
                </div>

                <div class="flex space-x-2">
                    <a href="{{ route('admin.konten.show', $konten->id) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium transition duration-150" title="Lihat Detail">
                        Detail
                    </a>
                    <a href="{{ route('admin.konten.edit', $konten->id) }}" class="text-yellow-600 hover:text-yellow-800 text-sm font-medium transition duration-150" title="Ubah Konten">
                        Edit
                    </a>
                    <form action="{{ route('admin.konten.destroy', $konten->id) }}" method="POST" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                onclick="return confirm('Apakah Anda yakin ingin menghapus konten: {{ $konten->judul }}?')" 
                                class="text-red-600 hover:text-red-800 text-sm font-medium transition duration-150" 
                                title="Hapus Konten">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-lg" role="alert">
                <p class="font-semibold text-yellow-700">Perhatian</p>
                <p class="text-yellow-600">Belum ada konten yang tersedia. Silakan tambahkan konten baru.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $kontens->links() }}
    </div>

</div>
@endsection