<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HoaDon;

class DoanhThuController extends Controller
{
    public function index(Request $request){
        $request->validate(['ngay' => ['nullable', 'date_format:Y-m-d']]);

        // Không chọn ngày thì lấy hôm nay
        $ngay = $request->input('ngay') ?: now()->toDateString();

        $dsHoaDon = HoaDon::with('ban', 'nguoiDung')
            ->where('hd_trangthai', 1)
            ->whereDate('hd_ngaythanhtoan', $ngay)
            ->orderBy('hd_ngaythanhtoan')
            ->get();

        $tongDoanhThu = $dsHoaDon->sum('hd_tongtien');

        return view('doanh-thu.index', compact('ngay', 'dsHoaDon', 'tongDoanhThu'));
    }
}
