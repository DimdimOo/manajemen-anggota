<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AnggotaController extends Controller
{
    public function index()
    {
        // gunakan paginate agar bisa pakai ->links()
        $users = User::where('role','anggota')->orderBy('name')->paginate(15);
        return view('admin.anggota.index', compact('users'));
    }

    public function create()
    {
        return view('admin.anggota.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nim' => 'nullable|string|max:50|unique:users,nim',
            'phone' => 'nullable|string|max:25',
            'alamat' => 'nullable|string|max:1000',
            'birth_date' => 'nullable|date',
            'joined_at' => 'nullable|date',
            // --- PERBAIKAN VALIDASI: Menggunakan integer values '1,2,3' ---
            'status_aktif' => 'nullable|in:1,2,3',
            // --- END PERBAIKAN ---
            'password' => 'required|string|min:6|confirmed',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['name','email','nim','phone','alamat','birth_date','joined_at','status_aktif']);
        $data['role'] = 'anggota';
        $data['password'] = Hash::make($request->password);
        
        // Memastikan nilai default adalah integer
        $data['status_aktif'] = $data['status_aktif'] ?? 1;

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        User::create($data);

        return redirect()->route('admin.anggota.index')->with('success','Anggota berhasil ditambahkan.');
    }

    public function edit(User $anggota)
    {
        return view('admin.anggota.edit', compact('anggota'));
    }

    public function update(Request $request, User $anggota)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$anggota->id,
            'nim' => 'nullable|string|max:50|unique:users,nim,'.$anggota->id,
            'phone' => 'nullable|string|max:25',
            'alamat' => 'nullable|string|max:1000',
            'birth_date' => 'nullable|date',
            'joined_at' => 'nullable|date',
            // --- PERBAIKAN VALIDASI: Menggunakan integer values '1,2,3' ---
            'status_aktif' => 'nullable|in:1,2,3',
            // --- END PERBAIKAN ---
            'password' => 'nullable|string|min:6|confirmed',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $anggota->name = $request->name;
        $anggota->email = $request->email;
        $anggota->nim = $request->nim;
        $anggota->phone = $request->phone;
        $anggota->alamat = $request->alamat;
        $anggota->birth_date = $request->birth_date;
        $anggota->joined_at = $request->joined_at;
        // --- PERBAIKAN PENUGASAN: Memastikan nilai default adalah integer 1 (aktif) ---
        $anggota->status_aktif = $request->status_aktif ?? 1; 
        // --- END PERBAIKAN ---

        if ($request->filled('password')) {
            $anggota->password = Hash::make($request->password);
        }

        if ($request->hasFile('avatar')) {
            // hapus file lama kalau ada
            if ($anggota->avatar && Storage::disk('public')->exists($anggota->avatar)) {
                Storage::disk('public')->delete($anggota->avatar);
            }
            $anggota->avatar = $request->file('avatar')->store('avatars','public');
        }

        $anggota->save();

        return redirect()->route('admin.anggota.index')->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(User $anggota)
    {
        if ($anggota->avatar && Storage::disk('public')->exists($anggota->avatar)) {
            Storage::disk('public')->delete($anggota->avatar);
        }
        $anggota->delete();
        return back()->with('success','Anggota dihapus.');
    }
}
