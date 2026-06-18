@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
    
    {{-- Header Selamat Datang --}}
    <div class="mb-8 border-b pb-3">
        <h1 class="text-3xl font-serif font-bold text-gray-900 mb-1">Dashboard Admin</h1>
        <p class="text-lg text-gray-600">
            Selamat datang, <b class="text-indigo-700">{{ Auth::user()->name }}</b>!
        </p>
    </div>

    {{-- ASUMSI: Data Statistik Cepat dari Controller (misalnya $totalAnggota, $saldoKas) --}}
    {{-- Jika data ini belum ada, Anda bisa menghapus bagian ini sementara. --}}
    
    {{-- @php
        // Data Dummy untuk ilustrasi (Ganti dengan data asli Anda)
        $totalAnggota = ; 
        $saldoKas = 1550000; 
        $sesiAktif = 1; 
    @endphp --}}

    <h2 class="text-2xl font-semibold text-gray-700 mb-4">Statistik Cepat</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
        
        {{-- Card Statistik: Total Anggota --}}
        <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-indigo-500">
            <p class="text-sm font-medium text-gray-500 uppercase">Total Anggota</p>
            <h3 class="text-4xl font-extrabold text-gray-900 mt-1">{{ $totalAnggota }}</h3>
        </div>

        {{-- Card Statistik: Saldo Kas --}}
        <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-green-500">
            <p class="text-sm font-medium text-gray-500 uppercase">Saldo Kas Saat Ini</p>
            <h3 class="text-3xl font-extrabold text-green-600 mt-1">Rp {{ number_format($saldoKas, 0, ',', '.') }}</h3>
        </div>

        {{-- Card Statistik: Sesi Absensi Aktif --}}
        <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-yellow-500">
            <p class="text-sm font-medium text-gray-500 uppercase">Sesi Absensi Aktif</p>
            <h3 class="text-4xl font-extrabold text-yellow-600 mt-1">{{ $sesiAktif }}</h3>
        </div>
    </div>
    
    <h2 class="text-2xl font-semibold text-gray-700 mb-4">Akses Cepat</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        {{-- 1. Manajemen Anggota --}}
        <a href="{{ route('admin.anggota.index') }}" class="block bg-white border border-indigo-200 hover:border-indigo-500 text-gray-800 rounded-xl p-6 shadow-lg transform hover:scale-[1.03] transition duration-300 ease-in-out">
            <div class="flex items-center space-x-4">
                <svg class="w-8 h-8 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M7.356 18.143A5.002 5.002 0 0112 15a5.002 5.002 0 014.644 3.143M12 10a2 2 0 100-4 2 2 0 000 4z"></path></svg>
                <div>
                    <h2 class="text-xl font-bold mb-0">Manajemen Anggota</h2>
                    <p class="text-gray-600 text-sm">Lihat, tambah, edit, dan hapus.</p>
                </div>
            </div>
        </a>

        {{-- 2. Kas --}}
        <a href="{{ route('admin.kas.index') }}" class="block bg-white border border-green-200 hover:border-green-500 text-gray-800 rounded-xl p-6 shadow-lg transform hover:scale-[1.03] transition duration-300 ease-in-out">
            <div class="flex items-center space-x-4">
                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 8h6m-5 0v1a3 3 0 003 3h.5a3 3 0 01-3 3H9a3 3 0 01-3-3v-1M9 8h6M9 8H6a2 2 0 00-2 2v6a2 2 0 002 2h12a2 2 0 002-2V10a2 2 0 00-2-2h-3m-5 0v3m0 0v1m0 0h1m0-1h.5a3 3 0 00-3-3H9a3 3 0 00-3 3v1"></path></svg>
                <div>
                    <h2 class="text-xl font-bold mb-0">Manajemen Kas</h2>
                    <p class="text-gray-600 text-sm">Kelola pemasukan dan pengeluaran kas.</p>
                </div>
            </div>
        </a>

        {{-- 3. Absensi --}}
        <a href="{{ route('admin.absensi.index') }}" class="block bg-white border border-yellow-200 hover:border-yellow-500 text-gray-800 rounded-xl p-6 shadow-lg transform hover:scale-[1.03] transition duration-300 ease-in-out">
            <div class="flex items-center space-x-4">
                <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div>
                    <h2 class="text-xl font-bold mb-0">Absensi</h2>
                    <p class="text-gray-600 text-sm">Buat sesi dan lihat data kehadiran.</p>
                </div>
            </div>
        </a>

        {{-- 4. Konten & Notifikasi --}}
        <a href="{{ route('admin.konten.index') }}" class="block bg-white border border-purple-200 hover:border-purple-500 text-gray-800 rounded-xl p-6 shadow-lg transform hover:scale-[1.03] transition duration-300 ease-in-out">
            <div class="flex items-center space-x-4">
                <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                <div>
                    <h2 class="text-xl font-bold mb-0">Konten</h2>
                    <p class="text-gray-600 text-sm">Kelola pengumuman.</p>
                </div>
            </div>
        </a>

          <a href="{{ route('admin.notifications.create') }}" class="block bg-white border border-purple-200 hover:border-purple-500 text-gray-800 rounded-xl p-6 shadow-lg transform hover:scale-[1.03] transition duration-300 ease-in-out">
            <div class="flex items-center space-x-4">
                <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                <div>
                    <h2 class="text-xl font-bold mb-0">Informasi</h2>
                    <p class="text-gray-600 text-sm">Kelola notifikasi.</p>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection