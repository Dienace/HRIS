<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Hr\DashboardController as HrDashboardController;
use App\Http\Controllers\Hr\DivisiController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
    Route::get('/login', fn(): RedirectResponse => redirect()->route('login'))->name('login.redirect');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function (): RedirectResponse {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        return redirect()->route($user->dashboardRoute());
    })->name('dashboard');

    Route::prefix('hr')
        ->name('hr.')
        ->middleware('role:admin_hr')
        ->group(function (): void {
            Route::get('/dashboard', [HrDashboardController::class, 'index'])->name('dashboard');

            Route::prefix('divisi')
                ->name('divisi.')
                ->group(function (): void {
                    Route::get('/', [DivisiController::class, 'divisiIndex'])->name('index');
                    Route::post('/create', [DivisiController::class, 'divisiCreate'])->name('create');
                    Route::put('/update/{id}', [DivisiController::class, 'divisiUpdate'])->name('update');
                    Route::delete('/delete/{id}', [DivisiController::class, 'divisiDelete'])->name('delete');
                });
        });

    Route::prefix('perusahaan')
        ->name('perusahaan.')
        ->middleware('role:perusahaan')
        ->group(function (): void {
            Route::view('/dashboard', 'roles.perusahaan-dashboard')->name('dashboard');
            Route::view('/riwayat', 'roles.perusahaan-dashboard', ['initialTab' => 'riwayat'])->name('riwayat');
        });

    Route::prefix('karyawan')
        ->name('karyawan.')
        ->middleware('role:karyawan')
        ->group(function (): void {
            Route::view('/dashboard', 'roles.karyawan-dashboard')->name('dashboard');
            Route::view('/scan-qr', 'roles.karyawan-dashboard', ['initialTab' => 'scan'])->name('scan-qr');
            Route::view('/profil', 'roles.karyawan-dashboard', ['initialTab' => 'profil'])->name('profil');
        });
});
