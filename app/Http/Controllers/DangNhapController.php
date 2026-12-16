<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class DangNhapController extends Controller
{
    public function hienForm(){
        return view('dang-nhap');
    }

    public function xuLy(Request $request){
        $dulieu = $request->validate([
            'nd_tendangnhap' => ['required', 'string'],
            'password'       => ['required', 'string'],
        ]);

        $thongtin = [
            'nd_tendangnhap' => strtolower($dulieu['nd_tendangnhap']),
            'password'       => $dulieu['password'],
            'nd_trangthai'   => 1,
        ];

        if(Auth::attempt($thongtin)){
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()
        ->withErrors(['nd_tendangnhap' => 'Tên Đăng Nhập hoặc Mật Khẩu không đúng, hoặc tài khoản đã bị khóa.'])
        ->onlyInput('nd_tendangnhap');
    }

    public function dangXuat(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerate();
        return redirect('/dang-nhap');
    }
}
