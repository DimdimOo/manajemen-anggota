@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white rounded-2xl shadow-md">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">📩 Notifikasi</h1>

    @if($notes->count())
        <div class="divide-y divide-gray-200">
            @foreach($notes as $notif)
                <div class="flex items-start gap-4 py-4 hover:bg-gray-50 transition rounded-lg px-3">
                    <!-- Icon status -->
                    <div class="flex-shrink-0">
                        @if(is_null($notif->read_at))
                            <span class="w-3 h-3 bg-indigo-500 rounded-full block mt-2"></span>
                        @else
                            <span class="w-3 h-3 bg-gray-300 rounded-full block mt-2"></span>
                        @endif
                    </div>

                    <!-- Isi notifikasi -->
                    <div class="flex-1">
                        <a href="{{ route('anggota.notifications.show', $notif->id) }}" 
                           class="block text-lg font-semibold text-indigo-600 hover:underline">
                            {{ $notif->data['judul'] ?? 'Pengumuman' }}
                        </a>
                        <p class="text-gray-600 text-sm mt-1">
                            {{ $notif->data['pesan'] ?? '' }}
                        </p>
                        <small class="text-gray-400 text-xs">
                            {{ $notif->created_at->diffForHumans() }}
                        </small>
                    </div>

                    <!-- Aksi -->
                    @if(is_null($notif->read_at))
                        <form action="{{ route('anggota.notifications.read', $notif->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="text-xs text-indigo-500 hover:text-indigo-700">
                                Tandai Dibaca
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-10 text-gray-500">
            <p class="text-lg">✨ Belum ada notifikasi untuk kamu.</p>
        </div>
    @endif
</div>
@endsection
