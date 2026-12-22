<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DangNhapController;
use App\Http\Controllers\MonUongController;


Route::get('/dang-nhap', [DangNhapController::class, 'hienForm'])->name('login');
Route::post('/dang-nhap', [DangNhapController::class, 'xuLy']);
Route::post('/dang-xuat', [DangNhapController::class, 'dangXuat']);

Route::middleware('auth')->group(function(){
    Route::get('/', fn () => view('trang-chu'));
});

Route::middleware(['auth', 'vaitro:1'])->group(function(){
    Route::get('/mon-uong', [MonUongController::class, 'index']);
    Route::get('/mon-uong/them', [MonUongController::class, 'hienFormThem']);
    Route::post('/mon-uong', [MonUongController::class, 'luu']);
    Route::post('/mon-uong/{mon}/doi-trang-thai', [MonUongController::class, 'doiTrangThai']);
});

