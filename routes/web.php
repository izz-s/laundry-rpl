<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,DashboardController,PelangganController,LayananController,PesananController,PembayaranController,LaporanController,UserController};
Route::middleware('guest')->group(function () {
    Route::get('/login',[AuthController::class,'index'])->name('login');
    Route::post('/login',[AuthController::class,'login'])->middleware('throttle:10,1');
});
Route::middleware('auth')->group(function () {
    Route::get('/',[DashboardController::class,'index'])->name('dashboard');
    Route::post('/logout',[AuthController::class,'logout'])->name('logout');
    Route::resource('pelanggan',PelangganController::class)->except(['show','destroy']);
    Route::get('/layanan',[LayananController::class,'index'])->name('layanan.index');
    Route::get('/status',[PesananController::class,'status'])->name('status.index');
    Route::resource('pesanan',PesananController::class)->only(['index','create','store','show']);
    Route::patch('/pesanan/{pesanan}/status',[PesananController::class,'updateStatus'])->name('pesanan.status');
    Route::get('/pesanan/{pesanan}/nota',[PesananController::class,'nota'])->name('pesanan.nota');
    Route::get('/pembayaran',[PembayaranController::class,'index'])->name('pembayaran.index');
    Route::post('/pesanan/{pesanan}/pembayaran',[PembayaranController::class,'store'])->name('pembayaran.store');
    Route::middleware('pemilik')->group(function () {
        Route::resource('layanan',LayananController::class)->only(['create','store','edit','update']);
        Route::resource('users',UserController::class)->only(['index','create','store','edit','update']);
        Route::get('/laporan',[LaporanController::class,'index'])->name('laporan.index');
    });
});
