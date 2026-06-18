@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4 sm:p-6 lg:p-8">

    {{-- Header dan Tombol Kembali --}}
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-gray-800">Detail Sesi Absensi</h2>
        <a href="{{ route('admin.absensi.index') }}" class="flex items-center text-indigo-600 hover:text-indigo-800 transition duration-150 ease-in-out">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali
        </a>
    </div>

    {{-- Card Informasi Sesi & Statistik --}}
    <div class="bg-white shadow-xl rounded-lg overflow-hidden mb-8">
        <div class="p-6 border-b bg-indigo-600 text-white">
            <h3 class="text-xl font-semibold">Kode Sesi: <span class="text-2xl font-extrabold">{{ $sesi->kode }}</span></h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-center border-b pb-4 mb-4">
                {{-- Waktu Mulai --}}
                <div>
                    <p class="text-sm font-medium text-gray-500">Mulai</p>
                    <p class="text-lg font-semibold text-gray-700">{{ \Carbon\Carbon::parse($sesi->periode_mulai)->format('d M Y H:i') }}</p>
                </div>
                {{-- Waktu Selesai --}}
                <div>
                    <p class="text-sm font-medium text-gray-500">Selesai</p>
                    <p class="text-lg font-semibold text-gray-700">{{ \Carbon\Carbon::parse($sesi->periode_selesai)->format('d M Y H:i') }}</p>
                </div>
                {{-- Status Sesi --}}
                <div>
                    <p class="text-sm font-medium text-gray-500">Durasi</p>
                    @php
                        $isExpired = \Carbon\Carbon::parse($sesi->periode_selesai)->isPast();
                    @endphp
                    <p class="text-lg font-semibold {{ $isExpired ? 'text-red-500' : 'text-green-500' }}">
                        {{ $isExpired ? 'Selesai' : 'Aktif' }}
                    </p>
                </div>
            </div>

            {{-- Statistik Cepat --}}
            @php
                $hadirCount = $sesi->absensi->where('status', 'hadir')->count();
                $pendingCount = $sesi->absensi->where('status', 'pending')->count();
                $totalCount = $sesi->absensi->count();
            @endphp
            
            <div class="grid grid-cols-3 gap-4">
                {{-- Hadir --}}
                <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                    <p class="text-2xl font-bold text-green-600">{{ $hadirCount }}</p>
                    <small class="text-sm font-medium text-green-500">Anggota Hadir</small>
                </div>
                {{-- Belum Absen / Pending --}}
                <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                    <p class="text-2xl font-bold text-yellow-600">{{ $pendingCount }}</p>
                    <small class="text-sm font-medium text-yellow-500">Belum Absen</small>
                </div>
                {{-- Total --}}
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                    <p class="text-2xl font-bold text-blue-600">{{ $totalCount }}</p>
                    <small class="text-sm font-medium text-blue-500">Total Anggota</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Daftar Kehadiran --}}
    <h3 class="text-2xl font-semibold text-gray-700 mb-4">Daftar Kehadiran Anggota</h3>
    <div class="bg-white shadow-xl rounded-lg overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Anggota</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu Scan</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($sesi->absensi as $index => $absen)
                    <tr class="{{ $absen->status == 'hadir' ? 'bg-green-50 hover:bg-green-100' : 'hover:bg-gray-50' }}">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $absen->user->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                            @if($absen->status == 'hadir')
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">HADIR</span>
                            @elseif($absen->status == 'pending')
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">BELUM ABSEN</span>
                            @else
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ strtoupper($absen->status) }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                            {{ $absen->scanned_at ? \Carbon\Carbon::parse($absen->scanned_at)->format('H:i:s') : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500 italic">
                            Belum ada data absensi yang tercatat untuk sesi ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection