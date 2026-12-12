
<?php

use App\Exports\MahasiswaExport;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\KirimEmailController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ManajemenAkunController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PersetujuanSuratController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Maatwebsite\Excel\Facades\Excel;

// Halaman Awal
Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Route Pengguna yang Sudah Login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Kirim Surat
    Route::get('/kirim-email', [KirimEmailController::class, 'create'])
        ->name('kirim-email.create');

    Route::post('/kirim-email', [KirimEmailController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('kirim-email.store');

    // Riwayat Surat
    Route::get('/kirim-email/riwayat', [KirimEmailController::class, 'index'])
        ->name('kirim-email.index');

    Route::get('/kirim-email/riwayat/{surat}', [KirimEmailController::class, 'detailRiwayat'])
        ->name('kirim-email.detail');

    // Tracking Email
    Route::get('/email/tracking/{token}', [KirimEmailController::class, 'tracking'])
        ->name('email.tracking');

    Route::get('/email/buka/{token}', [KirimEmailController::class, 'bukaSurat'])
        ->name('email.buka');

    // Persetujuan Surat (Khusus Pegawai)
    Route::prefix('persetujuan-surat')
        ->name('persetujuan-surat.')
        ->controller(PersetujuanSuratController::class)
        ->group(function () {

            Route::get('/', 'index')
                ->name('index');

            Route::get('/{surat}', 'show')
                ->name('show');

            Route::post('/{surat}/setujui', 'setujui')
                ->name('setujui');

            Route::post('/{surat}/tolak', 'tolak')
                ->name('tolak');
        });

});

/*
|--------------------------------------------------------------------------
| Route Khusus Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    // ==================== MAHASISWA ====================

    Route::get('/mhs', [MahasiswaController::class, 'index'])
        ->name('mahasiswa.index');

    Route::get('/mhs/create', [MahasiswaController::class, 'create'])
        ->name('mahasiswa.create');

    Route::post('/mhs', [MahasiswaController::class, 'store'])
        ->name('mahasiswa.store');

    Route::get('/mahasiswa/{mahasiswa}/edit', [MahasiswaController::class, 'edit'])
        ->name('mahasiswa.edit');

    Route::put('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'update'])
        ->name('mahasiswa.update');

    Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy'])
        ->name('mahasiswa.destroy');

    Route::get('/mhs/pdf', [MahasiswaController::class, 'pdf'])
        ->name('mahasiswa.pdf');

    Route::get('/mhs/export', function () {
        return Excel::download(
            new MahasiswaExport,
            'data-mahasiswa.xlsx'
        );
    })->name('mahasiswa.export');

    // ==================== JABATAN ====================

    Route::get('/jabatan', [JabatanController::class, 'index'])
        ->name('jabatan.index');

    Route::get('/jabatan/create', [JabatanController::class, 'create'])
        ->name('jabatan.create');

    Route::post('/jabatan', [JabatanController::class, 'store'])
        ->name('jabatan.store');

    Route::get('/jabatan/{jabatan}/edit', [JabatanController::class, 'edit'])
        ->name('jabatan.edit');

    Route::put('/jabatan/{jabatan}', [JabatanController::class, 'update'])
        ->name('jabatan.update');

    Route::delete('/jabatan/{id}', [JabatanController::class, 'destroy'])
        ->name('jabatan.destroy');

    // ==================== PEGAWAI ====================

    Route::get('/pegawai', [PegawaiController::class, 'index'])
        ->name('pegawai.index');

    Route::get('/pegawai/create', [PegawaiController::class, 'create'])
        ->name('pegawai.create');

    Route::post('/pegawai', [PegawaiController::class, 'store'])
        ->name('pegawai.store');

    Route::get('/pegawai/{pegawai}/edit', [PegawaiController::class, 'edit'])
        ->name('pegawai.edit');

    Route::put('/pegawai/{pegawai}', [PegawaiController::class, 'update'])
        ->name('pegawai.update');

    Route::delete('/pegawai/{id}', [PegawaiController::class, 'destroy'])
        ->name('pegawai.destroy');

    // ==================== MANAJEMEN AKUN ====================

    Route::get('/manajemen-akun', [ManajemenAkunController::class, 'index'])
        ->name('manajemen-akun.index');

    Route::get('/manajemen-akun/{akun}/edit', [ManajemenAkunController::class, 'edit'])
        ->name('manajemen-akun.edit');

    Route::put('/manajemen-akun/{akun}', [ManajemenAkunController::class, 'update'])
        ->name('manajemen-akun.update');

});

require __DIR__.'/auth.php';
