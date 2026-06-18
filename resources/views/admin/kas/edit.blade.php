@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Edit Periode Kas</h1>

    <form action="{{ route('admin.kas.update', $kas->id) }}" method="POST" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Kas</label>
            <input type="text" name="nama" value="{{ $kas->nama }}" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Jumlah (Rp)</label>
            <input type="number" name="jumlah" value="{{ $kas->jumlah }}" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Periode Mulai</label>
            <input type="date" name="periode_mulai" value="{{ $kas->periode_mulai }}" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Periode Selesai</label>
            <input type="date" name="periode_selesai" value="{{ $kas->periode_selesai }}" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
        </div>

        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
            Update Periode Kas
        </button>
    </form>
</div>
@endsection
