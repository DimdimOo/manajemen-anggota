@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4 sm:p-6 lg:p-8">
     
    {{-- Header --}}
    <h1 class="text-3xl font-bold font-serif text-gray-800 mb-6 border-b pb-2">Daftar Kode Absensi</h1>

       

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6" role="alert">
            <div class="flex items-center">
                <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <div>
                    <p class="font-bold">Berhasil!</p>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6" role="alert">
            <div class="flex items-center">
                <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586z" clip-rule="evenodd"></path></svg>
                <p>{{ session('error') }}</p>
            </div>
        </div>
    @endif

    {{-- Form Generate Kode --}}
    <div class="bg-white shadow-lg rounded-lg p-6 mb-8 border border-gray-200">
        <h2 class="text-xl font-semibold mb-4 text-gray-700">Buat Sesi Absensi Baru</h2>
        <form action="{{ route('admin.absensi.generate') }}" method="POST" class="flex items-end flex-wrap gap-4">
            @csrf
            <div class="flex-grow">
                <label for="durasi" class="block text-sm font-medium text-gray-600 mb-1">Durasi Absensi (Menit)</label>
                <input type="number" name="durasi" id="durasi" min="1" value="10" placeholder="Durasi (menit, default 10)" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-150" />
            </div>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-200 ease-in-out transform hover:scale-105">
                Generate Kode
            </button>
        </form>
    </div>

    {{-- Tabel Daftar Sesi --}}
    @if(!isset($sesi) || $sesi->isEmpty())
        <div class="bg-white p-6 rounded-lg shadow-lg text-center">
            <p class="text-gray-500 italic">Belum ada sesi absensi yang dibuat.</p>
        </div>
    @else
        <div class="bg-white shadow-xl rounded-lg overflow-x-auto border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Periode Mulai</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Periode Selesai</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Jumlah Hadir</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($sesi as $k)
                        <tr class="hover:bg-gray-50 transition duration-75">
                            <td class="px-6 py-4 whitespace-nowrap font-mono text-gray-800 font-semibold">{{ $k->kode }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ \Carbon\Carbon::parse($k->periode_mulai)->format('d M Y H:i') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ \Carbon\Carbon::parse($k->periode_selesai)->format('d M Y H:i') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-bold text-gray-800">
                                {{ $k->absensi ? $k->absensi->where('status', 'hadir')->count() : 0 }} / {{ $k->absensi->count() }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                <a href="{{ route('admin.absensi.show', $k->id) }}" class="bg-indigo-500 hover:bg-indigo-600 text-white px-3 py-1 rounded-lg text-xs font-medium mr-2 transition duration-150 ease-in-out">Detail</a>
                                
                                <form action="{{ route('admin.absensi.destroy', $k->id) }}" method="POST" class="inline-block" onsubmit="return confirm('ANDA YAKIN? Semua data absensi anggota yang terkait dengan kode ini juga akan terhapus.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-xs font-medium transition duration-150 ease-in-out">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

</div>
@endsection