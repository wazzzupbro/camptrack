
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\RentalController;

use App\Http\Controllers\Admin\EquipmentController as AdminEquipmentController;
use App\Http\Controllers\Admin\RentalController as AdminRentalController;


// HALAMAN BERANDA
Route::get('/', function () {
    return view('home');
})->name('home');


// KATALOG PERLENGKAPAN
Route::get('/perlengkapan', [EquipmentController::class, 'index'])
    ->name('equipment.index');


// FORM PENYEWAAN
Route::get('/sewa/{id}', [RentalController::class, 'create'])
    ->name('rental.create');


// SIMPAN PENYEWAAN
Route::post('/sewa', [RentalController::class, 'store'])
    ->name('rental.store');


// RIWAYAT PENYEWAAN
Route::get('/riwayat-penyewaan', [RentalController::class, 'riwayat'])
    ->name('rental.riwayat');


// HALAMAN ADMIN
Route::prefix('admin')->name('admin.')->group(function () {

    // Kelola perlengkapan
    Route::resource('perlengkapan', AdminEquipmentController::class);

    // Data penyewaan
    Route::get('/penyewaan', [AdminRentalController::class, 'index'])
        ->name('penyewaan.index');

    // Update status penyewaan
    Route::patch('/penyewaan/{id}/status', [AdminRentalController::class, 'updateStatus'])
        ->name('penyewaan.status');

});
