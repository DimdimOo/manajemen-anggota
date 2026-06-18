@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Daftar Konten</h2>
    <ul>
        @foreach($kontens as $konten)
            <li>
                <a href="{{ route('anggota.konten.show', $konten->id) }}">
                    {{ $konten->judul }}
                </a>
            </li>
        @endforeach
    </ul>

    {{ $kontens->links() }}
</div>
@endsection 
