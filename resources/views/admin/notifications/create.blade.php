@extends('layouts.app') {{-- atau layouts.admin --}}

@section('content')
<div class="max-w-4xl mx-auto py-10">
    <div class="bg-white p-8 md:p-10 rounded-xl shadow-2xl border border-gray-100">
        
        <h2 class="text-3xl font-extrabold text-gray-800 mb-6 border-b pb-2">
            ✉️ Kirim Pengumuman Instan
        </h2>

        {{-- Notifikasi Sukses --}}
        @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p class="font-bold">Berhasil!</p>
            <p>{{ session('success') }}</p>
        </div>
        @endif

        {{-- Formulir Utama --}}
        <form action="{{ route('admin.notifications.store') }}" method="POST">
            @csrf

            {{-- Bagian Target Pengiriman (Kirim Ke) --}}
            <div class="mb-6">
                <label for="send_to" class="block text-sm font-medium text-gray-700 mb-1">Target Penerima</label>
                <select id="send_to" name="send_to" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-150 ease-in-out py-2 px-3">
                    <option value="all">Semua Anggota</option>
                    <option value="multiple">Beberapa Anggota</option>
                    <option value="one">Satu Anggota</option>
                </select>
            </div>

            {{-- Pilihan Anggota (Multiple) --}}
            <div id="select-multiple" class="mb-6 hidden">
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Anggota (Centang beberapa):</label>
                <div class="border border-gray-300 rounded-lg p-3 max-h-48 overflow-y-auto bg-gray-50">
                    @foreach($anggota as $a)
                        <div class="flex items-center space-x-2 py-1 border-b last:border-b-0">
                            <input type="checkbox" name="user_ids[]" value="{{ $a->id }}" id="user-{{ $a->id }}" 
                                class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <label for="user-{{ $a->id }}" class="text-sm font-normal text-gray-600">
                                {{ $a->name }} (<span class="text-xs text-gray-500">{{ $a->email }}</span>)
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Pilihan Anggota (One) --}}
            <div id="select-one" class="mb-6 hidden">
                <label for="user_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih Satu Anggota</label>
                <select name="user_id" id="user_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-2 px-3">
                    <option value="">-- Pilih Anggota --</option>
                    @foreach($anggota as $a)
                        <option value="{{ $a->id }}">{{ $a->name }} ({{ $a->email }})</option>
                    @endforeach
                </select>
            </div>
            
            {{-- Bagian Input Konten --}}
            <div class="space-y-6">
                <div>
                    <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">Judul Pengumuman</label>
                    <input type="text" name="judul" id="judul" required placeholder="Judul singkat pengumuman"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-2 px-3">
                </div>

                <div>
                    <label for="pesan" class="block text-sm font-medium text-gray-700 mb-1">Isi Pesan Lengkap</label>
                    <textarea name="pesan" id="pesan" rows="4" required placeholder="Tulis pesan lengkap di sini..."
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-2 px-3"></textarea>
                </div>

                <div>
                    <label for="link" class="block text-sm font-medium text-gray-700 mb-1">Link Terkait (Opsional)</label>
                    <input type="url" name="link" id="link" placeholder="https://instagram.com/atau_link_lain"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-2 px-3">
                </div>
            </div>

            {{-- Tombol Kirim --}}
            <div class="mt-8">
                <button type="submit" class="w-full px-4 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition duration-150 ease-in-out">
                    Kirim Sekarang
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sendTo = document.getElementById('send_to');
    const selectMultiple = document.getElementById('select-multiple');
    const selectOne = document.getElementById('select-one');

    function toggleTargetSections() {
        // Sembunyikan semua
        selectMultiple.classList.add('hidden');
        selectOne.classList.add('hidden');

        // Tampilkan yang dipilih
        if (sendTo.value === 'multiple') {
            selectMultiple.classList.remove('hidden');
        } else if (sendTo.value === 'one') {
            selectOne.classList.remove('hidden');
        }
    }

    sendTo.addEventListener('change', toggleTargetSections);

    // Jalankan saat page load pertama kali untuk menampilkan default jika ada
    toggleTargetSections();
});
</script>
@endsection