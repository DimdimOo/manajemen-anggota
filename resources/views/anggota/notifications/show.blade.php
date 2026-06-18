@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white rounded shadow">
    <h1 class="text-2xl font-bold mb-4">{{ $notif->data['judul'] ?? 'Pengumuman' }}</h1>
    <p class="text-gray-700">{{ $notif->data['pesan'] ?? '' }}</p>

    @if(!empty($notif->data['link']))
        <a href="{{ $notif->data['link'] }}" class="mt-4 inline-block text-indigo-600">Buka link</a>
    @endif

    {{-- tombol tandai dibaca (POST) --}}
   <form action="{{ route('anggota.notifications.read', $notif->id) }}" method="POST">
    @csrf
    <button class="mt-4 bg-green-500 text-white px-3 py-1 rounded">
        Tandai dibaca
    </button>
</form>

</div>
@endsection
