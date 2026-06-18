@extends('layouts.app')

@section('content')
<div class="container mx-auto py-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-semibold">Daftar Anggota</h1>
        <a href="{{ route('admin.anggota.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">Tambah Anggota</a>
    </div>

    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2">#</th>
                    <th class="px-4 py-2">Foto</th>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">NIM</th>
                    <th class="px-4 py-2">Telepon</th>
                    <th class="px-4 py-2">Joined</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $i => $u)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $users->firstItem() + $i }}</td>
                    <td class="px-4 py-2">
                        @if($u->avatar)
                            <img src="{{ asset('storage/'.$u->avatar) }}" class="w-12 h-12 rounded-full object-cover">
                        @else
                            <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center text-sm text-gray-600">NO</div>
                        @endif
                    </td>
                    <td class="px-4 py-2">{{ $u->name }}</td>
                    <td class="px-4 py-2">{{ $u->email }}</td>
                    <td class="px-4 py-2">{{ $u->nim ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $u->phone ?? '-' }}</td>
                    <td class="px-4 py-2">{{ optional($u->joined_at)->format('Y-m-d') ?? '-' }}</td>
                    <td class="px-4 py-2">
                        {{-- Logika baru untuk menerjemahkan status_aktif (1, 2, 3) --}}
                        @php
                            $status = $u->status_aktif ?? 1; // Default ke 1 (Aktif)
                            $statusText = '';
                            $colorClass = '';
                            
                            switch ($status) {
                                case 1:
                                    $statusText = 'Aktif';
                                    $colorClass = 'bg-green-100 text-green-800';
                                    break;
                                case 2:
                                    $statusText = 'Nonaktif';
                                    $colorClass = 'bg-red-100 text-red-800';
                                    break;
                                case 3:
                                    $statusText = 'Cuti';
                                    $colorClass = 'bg-yellow-100 text-yellow-800';
                                    break;
                                default:
                                    $statusText = 'Tidak Dikenal';
                                    $colorClass = 'bg-gray-100 text-gray-800';
                                    break;
                            }
                        @endphp
                        
                        <span class="px-3 py-1 text-xs font-semibold leading-tight rounded-full {{ $colorClass }}">
                            {{ $statusText }}
                        </span>
                    </td>
                    <td class="px-4 py-2">
                        <a href="{{ route('admin.anggota.edit', $u->id) }}" class="text-indigo-600 mr-2 hover:text-indigo-800">Edit</a>
                        <form action="{{ route('admin.anggota.destroy', $u->id) }}" method="POST" class="inline-block">
                            @csrf
                            @method('DELETE')
                            {{-- PENTING: JANGAN gunakan confirm(), ganti dengan modal UI custom jika ini web app sungguhan --}}
                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus anggota ini? Data tidak dapat dikembalikan.')" class="text-red-600 hover:text-red-800">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
