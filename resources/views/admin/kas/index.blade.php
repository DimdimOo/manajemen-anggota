@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold mb-4">Daftar Periode Kas</h1>

    <a href="{{ route('admin.kas.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 mb-4 inline-block">+ Tambah Periode Kas</a>
     <a href="{{ route('admin.dashboard') }}" class="bg-gray-400 text-white px-3 py-1 rounded hover:bg-gray-500">Kembali</a>
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <table class="min-w-full bg-white border rounded shadow">
        <thead class="bg-gray-200">
            <tr>
                <th class="py-2 px-4 border">Nama Kas</th>
                <th class="py-2 px-4 border">Jumlah / Anggota</th>
                <th class="py-2 px-4 border">Periode</th>
                <th class="py-2 px-4 border">Aksi</th>
                <th class="py-2 px-4 border">Edit</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kasList as $kas)
            <tr class="text-center">
                <td class="py-2 px-4 border">{{ $kas->nama }}</td>
                <td class="py-2 px-4 border">Rp {{ number_format($kas->jumlah,0,',','.') }}</td>
                <td class="py-2 px-4 border">{{ $kas->periode_mulai }} s/d {{ $kas->periode_selesai }}</td>
                <td class="py-2 px-4 border">
                    <a href="{{ route('admin.kas.show', $kas->id) }}" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">Lihat</a>
                </td>
                <td>
                    <a href="{{ route('admin.kas.edit', $kas->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white px-2 py-1 rounded">Edit</a>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
