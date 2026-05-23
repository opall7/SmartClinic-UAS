<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('pasien.dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin Routes
    Route::middleware('can:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', \App\Livewire\Admin\Dashboard::class)->name('dashboard');
        Route::get('/pasien', \App\Livewire\Admin\PasienIndex::class)->name('pasien');
        Route::get('/dokter', \App\Livewire\Admin\DokterIndex::class)->name('dokter');
        Route::get('/appointment', \App\Livewire\Admin\AppointmentIndex::class)->name('appointment');
        Route::get('/rekam-medis', \App\Livewire\Admin\RekamMedisIndex::class)->name('rekam-medis');
    });

    // Pasien Routes
    Route::middleware('can:pasien')->prefix('pasien')->name('pasien.')->group(function () {
        Route::get('/dashboard', \App\Livewire\Pasien\Dashboard::class)->name('dashboard');
        Route::get('/booking', \App\Livewire\Pasien\Booking::class)->name('booking');
        Route::get('/riwayat', \App\Livewire\Pasien\Riwayat::class)->name('riwayat');
    });
});

require __DIR__.'/auth.php';
