@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-10 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold mb-4">Tambah Periode Kas</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.kas.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block mb-1 font-semibold">Nama Kas</label>
            <input type="text" name="nama" class="w-full border px-3 py-2 rounded" value="{{ old('nama') }}" required>
        </div>
        <div>
            <label class="block mb-1 font-semibold">Jumlah / Anggota</label>
            <input type="number" name="jumlah" class="w-full border px-3 py-2 rounded" value="{{ old('jumlah') }}" required>
        </div>
        <div>
            <label class="block mb-1 font-semibold">Periode Mulai</label>
            <input type="date" name="periode_mulai" class="w-full border px-3 py-2 rounded" value="{{ old('periode_mulai') }}" required>
        </div>
        <div>
            <label class="block mb-1 font-semibold">Periode Selesai</label>
            <input type="date" name="periode_selesai" class="w-full border px-3 py-2 rounded" value="{{ old('periode_selesai') }}" required>
        </div>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Simpan Periode</button>
    </form>
</div>
@endsection
