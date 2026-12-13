<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\LayananMaintenanceController;
use App\Http\Controllers\MobilController;


// ==========================================
// AUTHENTICATION
// ==========================================

// Halaman awal
Route::get('/', function () {
    return redirect()->route('register');
});

// Register
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Tes koneksi database
Route::get('/tes-koneksi', function () {
    try {
        DB::connection()->getPdo();
        return "DB berhasil connect!";
    } catch (\Exception $e) {
        return "DB gagal connect: " . $e->getMessage();
    }
})->withoutMiddleware('web');


// ==========================================
// ROUTE SETELAH LOGIN
// ==========================================

Route::middleware(['auth'])->group(function () {

    // HOME
    Route::get('/home', function () {
        return view('welcome');
    })->name('home');

    // DETAIL MOBIL LAMA
    Route::get('/detail-mobil', function () {
        return view('detailMobil');
    })->name('mobil.detail');

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    
    // ==========================================
    // MODUL ARMADA
    // ==========================================

    // Khusus Admin: CRUD Armada
    Route::middleware(['role:admin'])->group(function () {

        Route::get('/armada/create', [MobilController::class, 'create'])
            ->name('armada.create');

        Route::post('/armada', [MobilController::class, 'store'])
            ->name('armada.store');

        Route::get('/armada/{mobil}/edit', [MobilController::class, 'edit'])
            ->name('armada.edit');

        Route::put('/armada/{mobil}', [MobilController::class, 'update'])
            ->name('armada.update');

        Route::delete('/armada/{mobil}', [MobilController::class, 'destroy'])
            ->name('armada.destroy');
    });

    // Admin dan Petugas: melihat mobil
    Route::middleware(['role:admin,petugas'])->group(function () {

        Route::get('/armada', [MobilController::class, 'index'])
            ->name('armada.index');

        Route::get('/armada/{mobil}', [MobilController::class, 'show'])
            ->whereNumber('mobil')
            ->name('armada.show');
    });



    // ==========================================
    // MODUL PELANGGAN
    // ==========================================

    // Admin dan Petugas
    Route::middleware(['role:admin,petugas'])->group(function () {

        Route::get('/pelanggan', [PelangganController::class, 'index'])
            ->name('pelanggan.index');

        Route::get('/pelanggan/create', [PelangganController::class, 'create'])
            ->name('pelanggan.create');

        Route::post('/pelanggan', [PelangganController::class, 'store'])
            ->name('pelanggan.store');

        Route::get('/pelanggan/{id}/edit', [PelangganController::class, 'edit'])
            ->name('pelanggan.edit');

        Route::put('/pelanggan/{id}', [PelangganController::class, 'update'])
            ->name('pelanggan.update');
    });

    // Khusus Admin
    Route::middleware(['role:admin'])->group(function () {

        Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy'])
            ->name('pelanggan.destroy');
    });


    // ==========================================
    // MODUL PAKET RENTAL
    // ==========================================

    // Admin dan Petugas
    Route::middleware(['role:admin,petugas'])->group(function () {

        Route::get('/rental', [RentalController::class, 'index'])
            ->name('rental.index');

        Route::get('/rental/create', [RentalController::class, 'create'])
            ->name('rental.create');

        Route::post('/rental', [RentalController::class, 'store'])
            ->name('rental.store');

        Route::get('/rental/{id}/edit', [RentalController::class, 'edit'])
            ->name('rental.edit');

        Route::put('/rental/{id}', [RentalController::class, 'update'])
            ->name('rental.update');
    });

    // Khusus Admin
    Route::middleware(['role:admin'])->group(function () {

        Route::delete('/rental/{id}', [RentalController::class, 'destroy'])
            ->name('rental.destroy');
    });


    // ==========================================
    // MODUL DRIVER
    // ==========================================

    // Admin dan Petugas
    Route::middleware(['role:admin,petugas'])->group(function () {

        Route::get('/drivers', [DriverController::class, 'index'])
            ->name('drivers.index');

        Route::get('/drivers/create', [DriverController::class, 'create'])
            ->name('drivers.create');

        Route::post('/drivers', [DriverController::class, 'store'])
            ->name('drivers.store');
    });

    // Khusus Admin
    Route::middleware(['role:admin'])->group(function () {

        Route::delete('/drivers/{id}', [DriverController::class, 'destroy'])
            ->name('drivers.destroy');
    });


    // ==========================================
    // MODUL BENGKEL
    // ==========================================

    // Admin dan Petugas: melihat layanan
    Route::middleware(['role:admin,petugas'])->group(function () {

        Route::get('/bengkel', [LayananMaintenanceController::class, 'index'])
            ->name('bengkel.index');
    });

    // Khusus Admin: CRUD layanan
    Route::middleware(['role:admin'])->group(function () {

        Route::post('/bengkel', [LayananMaintenanceController::class, 'store'])
            ->name('bengkel.store');

        Route::get('/bengkel/{id}/edit', [LayananMaintenanceController::class, 'edit'])
            ->name('bengkel.edit');

        Route::put('/bengkel/{id}', [LayananMaintenanceController::class, 'update'])
            ->name('bengkel.update');

        Route::delete('/bengkel/{id}', [LayananMaintenanceController::class, 'destroy'])
            ->name('bengkel.destroy');
    });

});


// ==========================================
// API ENDPOINT (TANPA LOGIN)
// ==========================================

Route::get('/api/mobils', function () {
    return \App\Models\Mobil::all();
});

