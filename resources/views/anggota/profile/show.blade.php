@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden transform transition-all duration-300 hover:shadow-2xl">
        
        <!-- Header Profil (Avatar dan Nama) -->
        <div class="bg-indigo-600 p-8 sm:p-10 text-white flex flex-col sm:flex-row items-center justify-between">
            <div class="flex items-center space-x-4">
                
                {{-- AREA FOTO PROFIL (BISA DI-KLIK) --}}
                <button 
                    type="button" 
                    id="open-modal-btn" 
                    class="focus:outline-none transition transform hover:scale-105 active:scale-95 duration-200"
                    {{-- Hanya tampilkan tombol jika ada avatar --}}
                    @if($user->avatar) onclick="document.getElementById('avatar-modal').showModal()" @endif
                >
                    <img src="{{ $user->avatar ? asset('storage/'.$user->avatar) : 'https://placehold.co/100x100/374151/ffffff?text=U' }}" 
                        class="w-24 h-24 object-cover rounded-full border-4 border-indigo-200 shadow-lg" 
                        alt="Foto Profil">
                </button>
                
                <div class="text-center sm:text-left">
                    <h1 class="text-3xl font-extrabold">{{ $user->name }}</h1>
                    <p class="text-indigo-200 mt-1">{{ $user->email }}</p>
                </div>
            </div>
            
            {{-- Tombol Aksi Edit Profil --}}
            {{-- <div class="mt-6 sm:mt-0">
                <a href="{{ route('anggota.profile.edit') }}" 
                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-indigo-600 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white transition duration-150">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    Edit Profil
                </a>
            </div> --}}
        </div>

        <!-- Detail Informasi -->
        <div class="p-8 sm:p-10">
            <h2 class="text-2xl font-bold text-gray-800 border-b pb-3 mb-6">Informasi Detail</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-6 text-gray-700">
                
                {{-- NIM --}}
                <div class="flex items-center border-b pb-2">
                    <p class="font-semibold text-gray-500 w-32">NIM:</p>
                    <p class="font-medium text-gray-900">{{ $user->nim ?? 'NIM belum diisi' }}</p>
                </div>
                
                {{-- Nomor Telepon --}}
                <div class="flex items-center border-b pb-2">
                    <p class="font-semibold text-gray-500 w-32">No. HP:</p>
                    <p class="font-medium text-gray-900">{{ $user->phone ?? '-' }}</p>
                </div>
                
                {{-- Tanggal Lahir --}}
                <div class="flex items-center border-b pb-2">
                    <p class="font-semibold text-gray-500 w-32">Tgl. Lahir:</p>
                    <p class="font-medium text-gray-900">{{ optional($user->birth_date)->format('d F Y') ?? '-' }}</p>
                </div>
                
                {{-- Tanggal Bergabung --}}
                <div class="flex items-center border-b pb-2">
                    <p class="font-semibold text-gray-500 w-32">Bergabung:</p>
                    <p class="font-medium text-gray-900">{{ optional($user->created_at)->format('d F Y') ?? '-' }}</p>
                </div>
                
                {{-- Role (Jabatan) --}}
                <div class="flex items-center border-b pb-2">
                    <p class="font-semibold text-gray-500 w-32">Jabatan:</p>
                    <p class="font-medium text-indigo-600 font-bold capitalize">{{ $user->role }}</p>
                </div>

                {{-- Status Aktif (Badge) --}}
                <div class="flex items-center border-b pb-2">
                    <p class="font-semibold text-gray-500 w-32">Status Aktif:</p>
                    
                    {{-- Logika untuk menampilkan badge berdasarkan nilai integer status_aktif --}}
                    @php
                        // Catatan: Jika Anda sudah menerapkan Accessor di Model User.php,
                        // Anda bisa mengganti ini dengan: {{ $user->status_text }} dan class dari $user->status_color
                        $statusText = 'Tidak Diketahui';
                        $statusClass = 'bg-gray-100 text-gray-800'; // Default
                        
                        switch($user->status_aktif) {
                            case 1: 
                                $statusText = 'Aktif'; 
                                $statusClass = 'bg-green-100 text-green-800'; 
                                break;
                            case 2: 
                                $statusText = 'Nonaktif'; 
                                $statusClass = 'bg-red-100 text-red-800'; 
                                break;
                            case 3: 
                                $statusText = 'Cuti'; 
                                $statusClass = 'bg-yellow-100 text-yellow-800'; 
                                break;
                        }
                    @endphp

                    <span class="px-3 py-1 text-xs font-semibold leading-tight rounded-full {{ $statusClass }}">
                        {{ $statusText }}
                    </span>
                </div>
            </div>

            {{-- Alamat (Full Width) --}}
            <div class="mt-8 pt-4 border-t">
                <p class="font-semibold text-gray-500 mb-2">Alamat Lengkap:</p>
                <p class="text-gray-900 p-3 bg-gray-50 rounded-lg">{{ $user->alamat ?? 'Belum ada alamat tersimpan.' }}</p>
            </div>
            
        </div>
    </div>
</div>

{{-- MODAL / LIGHTBOX FOTO PROFIL --}}
@if($user->avatar)
<dialog id="avatar-modal" class="p-0 rounded-lg shadow-2xl backdrop:bg-black/80 w-11/12 max-w-xl max-h-screen">
    <div class="relative flex flex-col items-center justify-center p-4">
        {{-- Tombol Tutup --}}
        <button 
            onclick="document.getElementById('avatar-modal').close()" 
            class="absolute top-0 right-0 m-4 text-white hover:text-gray-200 transition bg-black/50 p-2 rounded-full z-10"
            aria-label="Tutup"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>

        {{-- Gambar Besar --}}
        <img 
            src="{{ asset('storage/'.$user->avatar) }}" 
            class="rounded-lg object-contain w-full max-h-[85vh]" 
            alt="Foto Profil Besar"
        >
        
        <p class="text-sm text-gray-500 mt-2">Klik di luar atau tombol 'X' untuk menutup.</p>
    </div>
</dialog>
@endif
{{-- AKHIR MODAL --}}
@endsection
