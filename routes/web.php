<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\FaceRegistrationController;

// ==========================================================
// CONTROLLER ADMIN
// ==========================================================

use App\Http\Controllers\Admin\PesertaController as AdminPesertaController;
use App\Http\Controllers\Admin\AbsensiController as AdminAbsensiController;
use App\Http\Controllers\Admin\IzinController as AdminIzinController;
use App\Http\Controllers\Admin\LogHarianController as AdminLogHarianController;
use App\Http\Controllers\Admin\LaporanController;

// ==========================================================
// CONTROLLER PESERTA
// ==========================================================

use App\Http\Controllers\Peserta\AbsensiController as PesertaAbsensiController;
use App\Http\Controllers\Peserta\RiwayatAbsensiController;
use App\Http\Controllers\Peserta\IzinController as PesertaIzinController;
use App\Http\Controllers\Peserta\LogHarianController as PesertaLogHarianController;


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {

    return view('auth.login');

})->name('login');


Route::post('/login', function (Request $request) {

    $credentials = $request->validate([

        'email' => [
            'required',
            'email'
        ],

        'password' => [
            'required'
        ],

    ]);


    if (
        Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )
    ) {

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }


    return back()
        ->withErrors([
            'email' => 'Email atau password yang dimasukkan salah.',
        ])
        ->onlyInput('email');

})->name('login.process');


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', function (Request $request) {

    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect()->route('login');

})
->middleware('auth')
->name('logout');


/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    if (Auth::check()) {

        return redirect()->route('dashboard');

    }

    return redirect()->route('login');

});


/*
|--------------------------------------------------------------------------
| SEMUA ROUTE YANG MEMBUTUHKAN LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {


    /*
    |--------------------------------------------------------------------------
    | PROFIL
    |--------------------------------------------------------------------------
    */

    Route::get('/profil', [
        ProfileController::class,
        'edit'
    ])->name('profile.index');


    Route::put('/profil', [
        ProfileController::class,
        'update'
    ])->name('profile.update');


    Route::put('/profil/password', [
        ProfileController::class,
        'updatePassword'
    ])->name('profile.password');


    Route::post('/profil/photo', [
        ProfileController::class,
        'updatePhoto'
    ])->name('profile.photo');


    Route::delete('/profil/photo', [
        ProfileController::class,
        'deletePhoto'
    ])->name('profile.photo.delete');


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [
        DashboardController::class,
        'index'
    ])->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {


            /*
            |--------------------------------------------------------------------------
            | DATA PESERTA
            |--------------------------------------------------------------------------
            */

            Route::resource(
                'peserta',
                AdminPesertaController::class
            )->except([
                'show'
            ]);


            /*
            |--------------------------------------------------------------------------
            | PENDAFTARAN FACE ID PESERTA
            |--------------------------------------------------------------------------
            |
            | Halaman kamera untuk mendaftarkan wajah peserta
            |
            */

            Route::get(
                '/peserta/{peserta}/daftar-wajah',
                [FaceRegistrationController::class, 'create']
            )->name('peserta.face.create');


            /*
            |--------------------------------------------------------------------------
            | SIMPAN FACE ID PESERTA
            |--------------------------------------------------------------------------
            |
            | Menyimpan face embedding peserta
            |
            */

            Route::post(
                '/peserta/{peserta}/daftar-wajah',
                [FaceRegistrationController::class, 'store']
            )->name('peserta.face.store');


            /*
            |--------------------------------------------------------------------------
            | DATA ABSENSI
            |--------------------------------------------------------------------------
            */

            Route::get('/absensi', [
                AdminAbsensiController::class,
                'index'
            ])->name('absensi.index');


            Route::get('/absensi/{id}', [
                AdminAbsensiController::class,
                'show'
            ])->name('absensi.show');


            /*
            |--------------------------------------------------------------------------
            | PENGAJUAN IZIN
            |--------------------------------------------------------------------------
            */

            Route::get('/izin', [
                AdminIzinController::class,
                'index'
            ])->name('izin.index');


            Route::put('/izin/{id}', [
                AdminIzinController::class,
                'update'
            ])->name('izin.update');


            /*
            |--------------------------------------------------------------------------
            | LOG HARIAN
            |--------------------------------------------------------------------------
            */

            // Halaman daftar log harian + filter peserta
            Route::get('/log-harian', [
                AdminLogHarianController::class,
                'index'
            ])->name('log.index');


            // Export Excel
            // Query peserta_id akan ikut dikirim dari halaman filter
            Route::get('/log-harian/export', [
                AdminLogHarianController::class,
                'export'
            ])->name('log.export');


            // Detail log harian
            // Diletakkan SETELAH route export
            Route::get('/log-harian/{id}', [
                AdminLogHarianController::class,
                'show'
            ])->name('log.show');


            /*
            |--------------------------------------------------------------------------
            | LAPORAN
            |--------------------------------------------------------------------------
            */

            Route::get('/laporan', [
                LaporanController::class,
                'index'
            ])->name('laporan.index');


            Route::get('/laporan/excel', [
                LaporanController::class,
                'excel'
            ])->name('laporan.excel');

        });


    /*
    |--------------------------------------------------------------------------
    | PESERTA
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:peserta')
        ->prefix('peserta')
        ->name('peserta.')
        ->group(function () {


            /*
            |--------------------------------------------------------------------------
            | ABSENSI
            |--------------------------------------------------------------------------
            */

            Route::get('/absensi', [
                PesertaAbsensiController::class,
                'index'
            ])->name('absensi.index');


            Route::post('/absensi/check-in', [
                PesertaAbsensiController::class,
                'checkIn'
            ])->name('absensi.checkin');


            Route::post('/absensi/check-out', [
                PesertaAbsensiController::class,
                'checkOut'
            ])->name('absensi.checkout');


            /*
            |--------------------------------------------------------------------------
            | RIWAYAT ABSENSI
            |--------------------------------------------------------------------------
            */

            Route::get('/riwayat-absensi', [
                RiwayatAbsensiController::class,
                'index'
            ])->name('riwayat.index');


            /*
            |--------------------------------------------------------------------------
            | PENGAJUAN IZIN
            |--------------------------------------------------------------------------
            */

            Route::get('/izin', [
                PesertaIzinController::class,
                'index'
            ])->name('izin.index');


            Route::get('/izin/create', [
                PesertaIzinController::class,
                'create'
            ])->name('izin.create');


            Route::post('/izin', [
                PesertaIzinController::class,
                'store'
            ])->name('izin.store');


            /*
            |--------------------------------------------------------------------------
            | LOG HARIAN
            |--------------------------------------------------------------------------
            */

            Route::get('/log-harian', [
                PesertaLogHarianController::class,
                'index'
            ])->name('log.index');


            Route::get('/log-harian/create', [
                PesertaLogHarianController::class,
                'create'
            ])->name('log.create');


            Route::post('/log-harian', [
                PesertaLogHarianController::class,
                'store'
            ])->name('log.store');


            Route::get('/log-harian/excel', [
                PesertaLogHarianController::class,
                'excel'
            ])->name('log.excel');

        });

});