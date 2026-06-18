@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold mb-4">Detail Kas: {{ $kas->nama }}</h1>
    <p class="mb-4">Periode: {{ $kas->periode_mulai }} s/d {{ $kas->periode_selesai }}</p>
    

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="mb-4">
        <a href="{{ route('admin.kas.edit', $kas->id) }}" class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500">Edit Kas</a>
        <a href="{{ route('admin.kas.index') }}" class="bg-gray-400 text-white px-3 py-1 rounded hover:bg-gray-500">Kembali</a>
        <a href="{{ route('admin.kas.exportPdf', $kas->id) }}" 
   class="inline-block px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
   Export PDF
</a>
    </div>

    <table class="min-w-full bg-white border rounded shadow">
        <thead class="bg-gray-200">
            <tr class="text-center">
                <th class="py-2 px-4 border">Nama Anggota</th>
                <th class="py-2 px-4 border">Jumlah</th>
                <th class="py-2 px-4 border">Status</th>
                <th class="py-2 px-4 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pembayaran as $p)
            <tr class="text-center">
                <td class="py-2 px-4 border">{{ $p->user->name }}</td>
                <td class="py-2 px-4 border">Rp {{ number_format($kas->jumlah,0,',','.') }}</td>
                <td class="py-2 px-4 border">
                    @if($p->status == 'lunas')
                        <span class="text-green-600 font-bold">LUNAS</span>
                    @else
                        <span class="text-red-600 font-bold">PENDING</span>
                    @endif
                </td>
                <td class="py-2 px-4 border">
                    @if($p->status == 'pending')
                    <form action="{{ route('admin.kas.lunas', [$kas->id, $p->id]) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">Tandai Lunas</button>
                    </form>
                    @else
                        <span class="text-gray-500">—</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
