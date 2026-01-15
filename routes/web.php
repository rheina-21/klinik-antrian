<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\AntrianController;
use App\Models\Antrian;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Route Dashboard: Menampilkan data berbeda untuk Admin dan User
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->role === 'admin') {
        // Admin melihat semua antrian hari ini
        $antrians = Antrian::with(['user', 'dokter'])
            ->whereDate('tanggal_daftar', now()->toDateString())
            ->orderBy('nomor_antrian', 'asc')
            ->get();
    } else {
        // User melihat antrian miliknya sendiri
        $antrians = Antrian::where('user_id', $user->id)
            ->with('dokter')
            ->latest()
            ->get();
    }

    return view('dashboard', compact('antrians'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Antrian Routes (Dapat diakses User & Admin)
    Route::resource('antrians', AntrianController::class);

    /*
    |--------------------------------------------------------------------------
    | Khusus Admin (NIM GENAP: Kelola Data & Panggil Antrian)
    |--------------------------------------------------------------------------
    */
    Route::middleware('can:admin-only')->group(function () {
        // Poli & Dokter Resources
        Route::resource('polis', PoliController::class);
        Route::resource('dokters', DokterController::class);
        
        // Fitur Utama: Panggil Antrian Berikutnya
        Route::post('/antrians/panggil-berikutnya', [AntrianController::class, 'panggilBerikutnya'])
            ->name('antrians.panggil');
    });
});

require __DIR__.'/auth.php';