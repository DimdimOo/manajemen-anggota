<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AnggotaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\KasController as AdminKasController;
use App\Http\Controllers\Anggota\KasController as AnggotaKasController;
use App\Http\Controllers\Anggota\AbsensiController as AnggotaAbsensiController;
use App\Http\Controllers\Anggota\AbsensiController;
use App\Http\Controllers\Admin\DashboardController; 
use App\Http\Controllers\Anggota\DashboardController as AnggotaDashboardController;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard sesuai role
Route::middleware(['auth'])->group(function () {
  

    // Admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
       
    // 1. Rute utama /admin (ditunjuk ke Controller)
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard'); // URL: /admin
    
    // 2. Rute alternatif /admin/dashboard (kita buat sebagai redirect agar URL bersih)
    Route::get('/dashboard', function () {
        return redirect()->route('admin.dashboard'); // Redirect ke /admin
    }); 
    Route::get('anggota', [AnggotaController::class, 'index'])->name('anggota.index');
        Route::get('anggota/create', [AnggotaController::class, 'create'])->name('anggota.create');
        Route::post('anggota', [AnggotaController::class, 'store'])->name('anggota.store');
        Route::get('anggota/{anggota}/edit', [AnggotaController::class, 'edit'])->name('anggota.edit');
        Route::put('anggota/{anggota}', [AnggotaController::class, 'update'])->name('anggota.update');
        Route::delete('anggota/{anggota}', [AnggotaController::class, 'destroy'])->name('anggota.destroy');
    });

    // Anggota
    Route::middleware('role:anggota')->prefix('anggota')->name('anggota.')->group(function () {
        Route::get('/', function () {
            return view('anggota.dashboard');
        })->name('dashboard');
    });

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
   
});
//Route kas
// Admin
Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/kas', [\App\Http\Controllers\Admin\KasController::class, 'index'])->name('kas.index');
    Route::get('/kas/create', [\App\Http\Controllers\Admin\KasController::class, 'create'])->name('kas.create');
    Route::post('/kas/store', [\App\Http\Controllers\Admin\KasController::class, 'store'])->name('kas.store');

    // Edit & Update
    Route::get('/kas/{kas}/edit', [\App\Http\Controllers\Admin\KasController::class, 'edit'])->name('kas.edit');
    Route::put('/kas/{kas}/update', [\App\Http\Controllers\Admin\KasController::class, 'update'])->name('kas.update');
    // Tampilkan semua periode kas
    Route::get('kas', [AdminKasController::class, 'index'])->name('kas.index');

    // Form buat periode kas baru
    Route::get('kas/create', [AdminKasController::class, 'create'])->name('kas.create');

    // Simpan periode kas baru
    Route::post('kas', [AdminKasController::class, 'store'])->name('kas.store');

    // Tampilkan detail kas dan pembayaran anggota
    Route::get('kas/{kas}', [AdminKasController::class, 'show'])->name('kas.show');

    // Tandai pembayaran lunas
   // Tandai pembayaran kas lunas
Route::post('/kas/{kas}/lunas/{pembayaranKas}', [\App\Http\Controllers\Admin\KasController::class, 'tandaiLunas'])
    ->name('kas.lunas');


});

// Anggota
Route::middleware(['auth','role:anggota'])->prefix('anggota')->name('anggota.')->group(function () {
    // Lihat tagihan kas
    Route::get('kas', [AnggotaKasController::class, 'index'])->name('kas.index');
});
//absensi
   // Admin
// Admin Absensi
Route::middleware(['auth','role:admin'])
    ->prefix('admin')
    ->name('admin.absensi.')
    ->group(function () {
        Route::get('absensi', [App\Http\Controllers\Admin\AbsensiController::class,'index'])->name('index');
        Route::get('absensi/create', [App\Http\Controllers\Admin\AbsensiController::class,'createSesi'])->name('create');
        Route::post('absensi', [App\Http\Controllers\Admin\AbsensiController::class,'storeSesi'])->name('store');
        
        // Tambahan untuk detail sesi
        Route::get('absensi/{id}', [App\Http\Controllers\Admin\AbsensiController::class,'show'])->name('show');

        // Kalau generate butuh route juga
        Route::post('absensi/generate', [App\Http\Controllers\Admin\AbsensiController::class,'generate'])->name('generate');
        Route::delete('absensi/{kodeAbsensi}', [App\Http\Controllers\Admin\AbsensiController::class, 'destroy'])->name('destroy');
    });
// Anggota
Route::middleware(['auth', 'role:anggota'])
    ->prefix('anggota')
    ->name('anggota.absensi.')
    ->group(function () {
        Route::get('absensi', [AbsensiController::class, 'index'])->name('index'); // Ubah ke AbsensiController (atau nama benar)
        Route::post('absensi/scan', [AbsensiController::class, 'scan'])->name('scan'); // Sama
       // Route::get('absensi/{absensi}', [AbsensiController::class, 'show'])->name('form'); // Tambahan: Untuk detail
         Route::get('absensi/form', [AbsensiController::class, 'form'])->name('form');
    });
  //  Route::middleware(['auth','role:anggota'])->prefix('anggota')->name('anggota.')->group(function () {
    //Route::get('absensi', [AnggotaAbsensiController::class, 'index'])->name('absensi.index');
   
    //Route::post('absensi/scan', [AnggotaAbsensiController::class, 'scan'])->name('absensi.scan');
// Admin Konten
Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.konten.')->group(function(){
    Route::get('konten', [App\Http\Controllers\Admin\KontenController::class, 'index'])->name('index');
    Route::get('konten/create', [App\Http\Controllers\Admin\KontenController::class, 'create'])->name('create');
    Route::post('konten', [App\Http\Controllers\Admin\KontenController::class, 'store'])->name('store');
    Route::get('konten/{id}', [App\Http\Controllers\Admin\KontenController::class, 'show'])->name('show');
    Route::get('konten/{id}/edit', [App\Http\Controllers\Admin\KontenController::class, 'edit'])->name('edit');
    Route::put('konten/{id}', [App\Http\Controllers\Admin\KontenController::class, 'update'])->name('update');
    Route::delete('konten/{id}', [App\Http\Controllers\Admin\KontenController::class, 'destroy'])->name('destroy');
});

// Anggota
Route::middleware(['auth','role:anggota'])->prefix('anggota')->name('anggota.')->group(function(){
 Route::get('/', [App\Http\Controllers\Anggota\DashboardController::class, 'index'])
        ->name('home');
    // dashboard
    Route::get('/dashboard', [App\Http\Controllers\Anggota\DashboardController::class, 'index'])
        ->name('dashboard');

    // konten
    Route::prefix('konten')->name('konten.')->group(function(){
        Route::get('/', [App\Http\Controllers\Anggota\KontenController::class, 'index'])->name('index');
        Route::get('/{id}', [App\Http\Controllers\Anggota\KontenController::class, 'show'])->name('show');
    });
});
Route::middleware(['auth','role:anggota'])->prefix('anggota')->name('anggota.')->group(function(){

    // dashboard sudah ada...

    // notifikasi
    Route::get('notifications', [App\Http\Controllers\Anggota\NotificationController::class,'index'])->name('notifications.index');
    Route::get('notifications/{id}', [App\Http\Controllers\Anggota\NotificationController::class,'show'])->name('notifications.show');
    Route::post('notifications/{id}/read', [App\Http\Controllers\Anggota\NotificationController::class,'markRead'])->name('notifications.read');
    Route::post('notifications/read-all', [App\Http\Controllers\Anggota\NotificationController::class,'readAll'])->name('notifications.readAll');
});

Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function(){
    Route::get('notifications/create', [App\Http\Controllers\Admin\NotificationController::class,'create'])->name('notifications.create');
    Route::post('notifications', [App\Http\Controllers\Admin\NotificationController::class,'store'])->name('notifications.store');
});

//profile admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
            Route::get('profile', [App\Http\Controllers\Admin\ProfileController::class, 'index'])
            ->name('profile.index');

                Route::post('profile', [App\Http\Controllers\Admin\ProfileController::class, 'update'])
                ->name('profile.update');
    });

    // Anggota
Route::middleware('role:anggota')->prefix('anggota')->name('anggota.')->group(function () {
    Route::get('/', fn() => view('anggota.dashboard'))->name('dashboard');

    // profile anggota
    Route::get('profil', [App\Http\Controllers\Anggota\ProfileController::class, 'show'])->name('profil.show');
    Route::patch('profil', [App\Http\Controllers\Anggota\ProfileController::class, 'update'])->name('profil.update');
});

//kas Admin
// routes/web.php — di dalam group admin
use App\Http\Controllers\Admin\KasController;

Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.kas.')->group(function(){
    // existing routes...
    Route::get('kas/{kas}', [KasController::class, 'show'])->name('show');
    // route export untuk detail kas
    Route::get('kas/{kas}/export-pdf', [KasController::class, 'exportPdf'])->name('exportPdf');
});




require __DIR__.'/auth.php';
