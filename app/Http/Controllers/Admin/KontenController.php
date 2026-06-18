<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konten;
use Illuminate\Http\Request;

class KontenController extends Controller
{
    public function index()
    {
        $kontens = Konten::latest()->paginate(10); // misal 10 per halaman

        return view('admin.konten.index', compact('kontens'));
    }

    public function create()
    {
        return view('admin.konten.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi' => 'nullable|string',
        ]);

        $path = $request->file('gambar')->store('konten', 'public');

        Konten::create([
            'judul' => $request->judul,
            'gambar' => $path,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.konten.index')->with('success', 'Konten berhasil ditambahkan!');
    }

    public function show($id)
    {
        $konten = Konten::findOrFail($id);
        return view('admin.konten.show', compact('konten'));
    }
    public function edit($id)
{
    $konten = Konten::findOrFail($id);
    return view('admin.konten.edit', compact('konten'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'judul' => 'required|string|max:255',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'deskripsi' => 'nullable|string',
    ]);

    $konten = Konten::findOrFail($id);

    // kalau ada upload gambar baru
    if ($request->hasFile('gambar')) {
        $path = $request->file('gambar')->store('konten', 'public');
        $konten->gambar = $path;
    }

    $konten->judul = $request->judul;
    $konten->deskripsi = $request->deskripsi;
    $konten->save();

    return redirect()->route('admin.konten.index')->with('success', 'Konten berhasil diperbarui!');
}

public function destroy($id)
{
    $konten = Konten::findOrFail($id);
    $konten->delete();

    return redirect()->route('admin.konten.index')->with('success', 'Konten berhasil dihapus!');
}

}
