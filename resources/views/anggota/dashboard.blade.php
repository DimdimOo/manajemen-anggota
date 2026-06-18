@extends('layouts.app')

@section('content')

{{-- ==================================================================== --}}
{{-- CONTAINER UTAMA (Dashboard Anggota) --}}
{{-- ==================================================================== --}}
<div class="max-w-7xl mx-auto py-12 sm:px-6 lg:px-8">

    {{-- HEADER SAMBUTAN --}}
    <h1 class="text-4xl font-extrabold text-gray-900 mb-10 border-b pb-4">
        Selamat Datang, <span class="text-indigo-600">{{ Auth::user()->name }}</span>!
    </h1>

    {{-- ==================================================================== --}}
    {{-- BAGIAN SLIDER/CAROUSEL (Konten Kegiatan Terbaru) --}}
    {{-- Menggunakan Alpine.js untuk fungsionalitas slider otomatis --}}
    {{-- ==================================================================== --}}
    <div 
        x-data="{ active: 0, count: {{ $kontens->count() }} }"
        x-init="if(count > 1) setInterval(() => { active = (active + 1) % count }, 5000)"
        class="relative mb-12 overflow-hidden rounded-xl shadow-lg border border-gray-200">

        @if($kontens->count() > 0)
            <div 
                class="flex transition-transform duration-700 ease-in-out"
                :style="'transform: translateX(-' + (active * 100) + '%)'">
                
                @foreach($kontens as $konten)
                    {{-- Setiap Slide --}}
                    <div class="w-full flex-shrink-0 relative">
                        <img 
                            src="{{ asset('storage/'.$konten->gambar) }}" 
                            alt="{{ $konten->judul }}" 
                            class="w-full h-80 object-cover" {{-- Disesuaikan menjadi h-80 agar tidak terlalu pendek --}}
                        >
                        
                        {{-- Overlay Judul Konten --}}
                        <a href="{{ route('anggota.konten.show', $konten->id) }}"
                           class="absolute inset-0 bg-black bg-opacity-40 flex items-end p-6 transition duration-300 hover:bg-opacity-60">
                            <h2 class="text-2xl font-semibold text-white">
                                {{ $konten->judul }}
                            </h2>
                        </a>
                    </div>
                @endforeach
            </div>

            {{-- Indikator (Dots) Slider --}}
            <div class="absolute bottom-4 left-0 right-0 flex justify-center space-x-2">
                @for ($i = 0; $i < $kontens->count(); $i++)
                    <button 
                        @click="active = {{ $i }}"
                        :class="{ 'bg-white': active === {{ $i }}, 'bg-gray-400': active !== {{ $i }} }"
                        class="w-3 h-3 rounded-full transition-colors duration-300 focus:outline-none"></button>
                @endfor
            </div>

        @else
            {{-- Konten Kosong --}}
            <div class="bg-gray-50 text-center py-12 text-gray-500 rounded-xl">
                Belum ada konten kegiatan yang dibagikan.
            </div>
        @endif
    </div>

    {{-- ==================================================================== --}}
    {{-- MENU AKSES CEPAT (Quick Links/Cards) --}}
    {{-- ==================================================================== --}}
    <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
        
        {{-- CARD 1: Manajemen Kas --}}
        <a href="{{ route('anggota.kas.index') }}" 
           class="bg-white p-8 rounded-xl shadow-lg border-b-4 border-green-500 
                  transform hover:scale-[1.03] transition duration-300 
                  flex flex-col items-start justify-between space-y-3">
            
            <svg class="w-8 h-8 text-green-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2-4v1a3 3 0 003 3h.5a3 3 0 00-3-3H9a3 3 0 00-3-3v-1m5-2v3m0 0v1m0 0h1m0-1h.5a3 3 0 00-3-3H9a3 3 0 00-3 3v1"></path></svg>
            
            <div class="text-2xl font-bold text-gray-800">Manajemen Kas</div>
            <div class="text-sm text-gray-500">Lihat semua tagihan dan riwayat pembayaran kas Anda.</div>
            
            <span class="text-sm font-semibold text-green-600 mt-2">Akses Sekarang →</span>
        </a>

        {{-- CARD 2: Absensi Kegiatan --}}
        <a href="{{ route('anggota.absensi.index') }}" 
           class="bg-white p-8 rounded-xl shadow-lg border-b-4 border-indigo-500 
                  transform hover:scale-[1.03] transition duration-300 
                  flex flex-col items-start justify-between space-y-3">
            
            <svg class="w-8 h-8 text-indigo-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h.01M16 11h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0zM7 16h10a2 2 0 002-2v-4a2 2 0 00-2-2H7a2 2 0 00-2 2v4a2 2 0 002 2z"></path></svg>

            <div class="text-2xl font-bold text-gray-800">Absensi Kegiatan</div>
            <div class="text-sm text-gray-500">Cek status kehadiran dan daftar kegiatan yang akan datang.</div>
            
            <span class="text-sm font-semibold text-indigo-600 mt-2">Absen Hari Ini →</span>
        </a>
        
        {{-- CARD 3: Pengaturan Akun --}}
        <a href="{{ route('anggota.notifications.index') }}" {{-- Ganti dengan route pengaturan akun Anda --}}
           class="bg-white p-8 rounded-xl shadow-lg border-b-4 border-gray-400 
                  transform hover:scale-[1.03] transition duration-300 
                  flex flex-col items-start justify-between space-y-3">
            
            <svg class="w-8 h-8 text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37a1.724 1.724 0 002.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            
            <div class="text-2xl font-bold text-gray-800">Notifikasi</div>
            <div class="text-sm text-gray-500">Cek Notifikasi Dari Admin.</div>
            
            <span class="text-sm font-semibold text-gray-600 mt-2">Lihat Sekarang →</span>
        </a>
        
    </div>
</div>
@endsection