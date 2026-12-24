<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HoaDon;
use App\Models\MonUong;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class HoaDonController extends Controller
{
    public function xem(HoaDon $hoaDon){
        $hoaDon->load('ban', 'chiTietHoaDon.monUong');

        $dsMon = MonUong::where('mon_trangthai', 1)->orderBy('mon_ten')->get();

        return view('hoa-don.xem', compact('hoaDon', 'dsMon'));
    }

    public function themMon(Request $request, HoaDon $hoaDon){
        if($hoaDon->hd_trangthai !== 0){
            return back()->withErrors('Hóa đơn đã thanh toán, không thể thêm món');
        }

        $dulieu = $request->validate([
            'mon_id'       => ['required', Rule::exists('mon_uong', 'mon_id')->where('mon_trangthai', 1)],
            'cthd_soluong' => ['required', 'integer', 'min:1', 'max:100'],
            'cthd_ghichu'  => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function() use($hoaDon, $dulieu){
            $mon = MonUong::findOrFail($dulieu['mon_id']);

            $ct = $hoaDon->chiTietHoaDon()->firstOrNew([
                'mon_id'      => $mon->mon_id,
                'cthd_ghichu' => $dulieu['cthd_ghichu'] ?? null,
                'cthd_dongia' => $mon->mon_gia,
            ]);
            $ct->cthd_soluong += $dulieu['cthd_soluong'];
            $ct->save();
            
            $hoaDon->update([
                'hd_tongtien' => $hoaDon->chiTietHoaDon()->sum(DB::raw('cthd_soluong * cthd_dongia')),
            ]);
        });
        return redirect('/hoa-don/' . $hoaDon->hd_id);
    }

    public function thanhToan(HoaDon $hoaDon){
        if($hoaDon->hd_trangthai !== 0){
            return back()->withErrors('Hóa đơn đã thanh toán rồi');
        }

        DB::transaction(function () use($hoaDon){
            $hoaDon->update([
                'hd_trangthai'     => 1,
                'hd_ngaythanhtoan' => now(),
            ]);
            $hoaDon->ban->update(['ban_trangthai' => 0]);
        });

        return redirect('/ban')->with('thanhcong', 'Đã thanh toán hóa đơn #' . $hoaDon->hd_id . '.');
    }
}
