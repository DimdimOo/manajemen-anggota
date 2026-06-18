@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Tagihan Kas Kamu</h1>

    <table class="w-full border-collapse border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-4 py-2">Nama Kas</th>
                <th class="border px-4 py-2">Jumlah</th>
                <th class="border px-4 py-2">Periode</th>
                <th class="border px-4 py-2">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tagihan as $t)
            <tr class="hover:bg-gray-50">
                <td class="border px-4 py-2">{{ $t->kas->nama ?? '-' }}</td>
                <td class="border px-4 py-2">Rp {{ number_format($t->jumlah, 0, ',', '.') }}</td>
                <td class="border px-4 py-2">{{ $t->kas->periode_mulai ?? '-' }} s/d {{ $t->kas->periode_selesai ?? '-' }}</td>
                <td class="border px-4 py-2">
                    <span class="{{ $t->status == 'lunas' ? 'text-green-600' : 'text-red-600' }}">
                        {{ ucfirst($t->status) }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
