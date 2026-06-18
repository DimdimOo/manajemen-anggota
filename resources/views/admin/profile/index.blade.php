@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-gradient-to-br from-indigo-50 to-white rounded-2xl shadow-lg">
    <h1 class="text-3xl font-bold mb-6 text-indigo-700">👑 Profil Administrator</h1>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="block font-semibold text-gray-700">Nama</label>
            <input type="text" name="name" value="{{ old('name', $admin->name) }}"
                   class="w-full mt-1 border rounded-lg p-2 focus:ring focus:ring-indigo-300">
            @error('name')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

    <div>
    <label class="block font-semibold text-gray-700">Email</label>
    <input type="email" name="email" value="{{ old('email', $admin->email) }}"
           class="w-full mt-1 border rounded-lg p-2 focus:ring focus:ring-indigo-300">
    @error('email')
        <p class="text-red-500 text-sm">{{ $message }}</p>
    @enderror
</div>

        <div>
            <label class="block font-semibold text-gray-700">Password Baru</label>
            <input type="password" name="password"
                   class="w-full mt-1 border rounded-lg p-2 focus:ring focus:ring-indigo-300">
            <small class="text-gray-500">Kosongkan jika tidak ingin mengubah</small>
        </div>

        <div>
            <label class="block font-semibold text-gray-700">Konfirmasi Password</label>
            <input type="password" name="password_confirmation"
                   class="w-full mt-1 border rounded-lg p-2 focus:ring focus:ring-indigo-300">
        </div>

        <div class="flex justify-end">
            <button class="bg-indigo-600 text-white px-5 py-2 rounded-lg shadow hover:bg-indigo-700 transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
