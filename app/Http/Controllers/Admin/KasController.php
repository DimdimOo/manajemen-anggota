<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kas;
use App\Models\User;
use App\Models\PembayaranKas;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class KasController extends Controller
{
    // Tampilkan semua periode kas
    public function index()
    {
        // Ambil semua kas, urut dari terbaru
        $kasList = Kas::with('pembayaran.user')
            ->orderBy('periode_mulai', 'desc')
            ->get();

        return view('admin.kas.index', compact('kasList'));
    }

    // Form buat periode kas baru
    public function create()
    {
        return view('admin.kas.create');
    }

    // Simpan periode kas baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'required|date|after_or_equal:periode_mulai',
        ]);

        $kas = Kas::create($request->only(['nama','jumlah','periode_mulai','periode_selesai']));

        // Buat pembayaran otomatis untuk semua anggota
        $anggota = User::where('role', 'anggota')->get();
        foreach($anggota as $user){
            PembayaranKas::create([
                'user_id' => $user->id,
                'kas_id' => $kas->id,
                'jumlah' => $kas->jumlah,
                'status' => 'pending'
            ]);
        }

        return redirect()->route('admin.kas.index')->with('success', 'Periode kas berhasil dibuat.');
    }
    // Tampilkan form edit
public function edit(Kas $kas)
{
    return view('admin.kas.edit', compact('kas'));
}

// Update kas
public function update(Request $request, Kas $kas)
{
    $request->validate([
        'nama' => 'required',
        'jumlah' => 'required|numeric',
        'periode_mulai' => 'required|date',
        'periode_selesai' => 'required|date|after_or_equal:periode_mulai',
    ]);

     $kas->update($request->only(['nama','jumlah','periode_mulai','periode_selesai']));;

        //  \App\Models\PembayaranKas::where('kas_id', $kas->id)
        // ->update(['jumlah' => $kas->jumlah]);
      PembayaranKas::where('kas_id', $kas->id)
            ->where('status', 'pending')
            ->update(['jumlah' => $kas->jumlah]); 
 // Redirect ke detail kas agar terlihat perubahan terbaru
    return redirect()->route('admin.kas.show', $kas->id)
    ->with('success', 'Periode kas berhasil diperbarui.');
}

    // Tampilkan detail kas dan status pembayaran anggota
    public function show(Kas $kas)
    {
        $pembayaran = $kas->pembayaran()->with('user')->get();
        return view('admin.kas.show', compact('kas', 'pembayaran'));
    }

    // Tandai pembayaran sebagai lunas
    public function tandaiLunas(Kas $kas, PembayaranKas $pembayaranKas)
{
    $pembayaranKas->update(['status' => 'lunas']);
    return back()->with('success', 'Pembayaran berhasil ditandai lunas.');
}
     // export detail kas ke PDF
    public function exportPdf(Kas $kas)
    {
        // load relasi pembayaran + user
        $kas->load(['pembayaran.user']);

        // optional: hitung ringkasan
        $totalTagihan = $kas->pembayaran->sum('jumlah');
        $totalLunas = $kas->pembayaran->where('status','lunas')->sum('jumlah');

        // generate view untuk PDF
        $pdf = Pdf::loadView('admin.kas.pdf_detail', compact('kas','totalTagihan','totalLunas'))
                  ->setPaper('a4', 'portrait')
                  ->setOptions(['isRemoteEnabled' => true]); // enable gambar via URL jika diperlukan

        // download (atau ->stream() untuk dibuka di browser)
        return $pdf->download("laporan_kas_{$kas->id}.pdf");
    }

}
