@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto py-8">
    <h1 class="text-2xl font-bold mb-4">Absensi — Masukkan Kode</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 rounded mb-3">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-2 rounded mb-3">{{ session('error') }}</div>
    @endif

    <form action="{{ route('anggota.absensi.scan') }}" method="POST">
        @csrf
        <input type="text" name="kode" placeholder="Masukkan kode/scan QR" class="w-full border px-3 py-2 rounded mb-3" required>
        <button class="bg-green-600 text-white px-4 py-2 rounded">Kirim</button>
    </form>
</div>
@endsection
