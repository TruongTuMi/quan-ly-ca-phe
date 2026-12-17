<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DangNhapController;

Route::get('/dang-nhap', [DangNhapController::class, 'hienForm'])->name('login');
Route::post('/dang-nhap', [DangNhapController::class, 'xuLy']);
Route::post('/dang-xuat', [DangNhapController::class, 'dangXuat']);

Route::middleware('auth')->group(function(){
    Route::get('/', fn () => view('trang-chu'));
});

Route::middleware(['auth', 'vaitro:1'])->group(function(){
    Route::get('/chi-quan-ly', fn() => 'Chao quan ly');
});

