<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DangNhapController;
use App\Http\Controllers\MonUongController;
use App\Http\Controllers\BanHangController;
use App\Http\Controllers\HoaDonController;
use App\Http\Controllers\DoanhThuController;

Route::get('/dang-nhap', [DangNhapController::class, 'hienForm'])->name('login');
Route::post('/dang-nhap', [DangNhapController::class, 'xuLy']);
Route::post('/dang-xuat', [DangNhapController::class, 'dangXuat']);

Route::middleware('auth')->group(function(){
    Route::get('/', fn () => view('trang-chu'));
    Route::get('/ban', [BanHangController::class, 'index']);
    Route::post('/ban/{ban}/mo', [BanHangController::class, 'moBan']);
    Route::get('/hoa-don/{hoaDon}', [HoaDonController::class, 'xem']);
    Route::post('/hoa-don/{hoaDon}/them-mon', [HoaDonController::class, 'themMon']);
    Route::post('/hoa-don/{hoaDon}/xoa-mon/{chiTiet}', [HoaDonController::class, 'xoaMon']);
    Route::post('/hoa-don/{hoaDon}/huy', [HoaDonController::class, 'huy']);
    Route::post('/hoa-don/{hoaDon}/thanh-toan', [HoaDonController::class, 'thanhToan']);
});

Route::middleware(['auth', 'vaitro:1'])->group(function(){
    Route::get('/doanh-thu', [DoanhThuController::class, 'index']);
    Route::get('/mon-uong', [MonUongController::class, 'index']);
    Route::get('/mon-uong/them', [MonUongController::class, 'hienFormThem']);
    Route::post('/mon-uong', [MonUongController::class, 'luu']);
    Route::get('/mon-uong/{mon}/sua', [MonUongController::class, 'hienFormSua']);
    Route::post('/mon-uong/{mon}', [MonUongController::class, 'capNhat']);
    Route::post('/mon-uong/{mon}/doi-trang-thai', [MonUongController::class, 'doiTrangThai']);
});

