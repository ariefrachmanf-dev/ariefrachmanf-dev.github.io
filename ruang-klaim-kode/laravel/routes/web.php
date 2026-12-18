<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\StageController;
use App\Http\Controllers\ToolController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Ruang Klaim — Medical Go (19 frame Figma)
|--------------------------------------------------------------------------
| Landing, masuk, registrasi, dan pendaftaran tercatat terbuka;
| ruang kerja di balik login demo (middleware demo.auth).
| Ganti dengan auth Laravel saat produksi.
*/

// Halaman publik
Route::get('/', [PageController::class, 'landing'])->name('landing');
Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');
Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
Route::get('/daftar/tercatat', [AuthController::class, 'registered'])->name('register.recorded');
Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

// Status backend demo (dipakai indikator database; aman dibuka publik,
// hanya meneruskan status /api/health tanpa data pasien).
Route::get('/api-status', [ToolController::class, 'apiStatus'])->name('api.status');

// Ruang kerja portal
Route::middleware(['demo.auth', 'role.scope'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Satu pintu: isi data pasien + upload dokumen + verifikasi semua di tahap 01.
    Route::redirect('/pasien/tambah', '/tahap/verifikasi-pasien');
    Route::redirect('/pasien/tambah/data-contoh', '/tahap/verifikasi-pasien');

    Route::get('/profil-rumah-sakit', [HospitalController::class, 'profile'])->name('hospital.profile');

    // Sepuluh tahap alur klaim + varian jalur tanpa laboratorium,
    // tinjauan manual, dan pengajuan tercatat (slug di DemoData).
    Route::get('/tahap/{slug}', [StageController::class, 'show'])->name('stages.show');
    Route::get('/dokumen/pratinjau', [StageController::class, 'dokumenPreview'])->name('dokumen.preview');
    Route::post('/tahap/{slug}', [StageController::class, 'store'])->name('stages.store');

    // Perangkat Ruang Klaim (dipertahankan di luar frame Figma)
    Route::get('/panel-kode-manual', [ToolController::class, 'codePanel'])->name('tools.code-panel');
    Route::post('/panel-kode-manual/cek', [ToolController::class, 'validateCode'])->name('tools.code-panel.check');
    Route::get('/ai-demo', [ToolController::class, 'aiDemo'])->name('tools.ai-demo');
    Route::get('/manual-book', [PageController::class, 'manualBook'])->name('tools.manual-book');
});
