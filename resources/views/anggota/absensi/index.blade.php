@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold mb-4">Riwayat Absensi</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif
    @if(session('info'))
        <div class="bg-blue-100 text-blue-800 p-3 rounded mb-4">
            {{ session('info') }}
        </div>
    @endif

    <table class="min-w-full bg-white border rounded shadow">
        <thead class="bg-gray-200">
            <tr>
                <th class="py-2 px-4 border">Kode</th>
                <th class="py-2 px-4 border">Periode</th>
                <th class="py-2 px-4 border">Status</th>
                <th class="py-2 px-4 border">Waktu Scan</th>
                  <th class="py-2 px-4 border">absen</th>
            </tr>
        </thead>
        <tbody>
            @forelse($absensi as $a)
                <tr class="text-center">
                    <td class="py-2 px-4 border">{{ $a->kodeAbsensi->kode }}</td>
                    <td class="py-2 px-4 border">
                        {{ $a->kodeAbsensi->periode_mulai }} <br>
                        s/d {{ $a->kodeAbsensi->periode_selesai }}
                    </td>
                    <td class="py-2 px-4 border">
                        @if($a->status === 'hadir')
                            <span class="text-green-600 font-bold">HADIR</span>
                        @else
                            <span class="text-red-600 font-bold">PENDING</span>
                        @endif
                    </td>
                    <td class="py-2 px-4 border">
                        {{ $a->scanned_at ?? '-' }}
                    </td>
                    <td class="py-2 px-4 border">
                    <a href="{{route('anggota.absensi.form') }}" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">Lihat</a>
                </td>
                </tr>
                
             
</div>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-gray-500">
                        Belum ada data absensi.
                    </td>
                </tr>
                
                
            @endforelse
        </tbody>
    </table>
</div>
@endsection
