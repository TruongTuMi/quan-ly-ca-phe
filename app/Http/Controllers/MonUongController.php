<?php

namespace App\Http\Controllers;

use App\Models\DanhMuc;
use Illuminate\Http\Request;
use App\Models\MonUong;

class MonUongController extends Controller
{
    public function index(){
        $dsMon = MonUong::with('danhMuc')->orderBy('mon_id')->get();

        return view('mon-uong.index', compact('dsMon'));
    }
    
    public function hienFormThem(){
        $dsDanhMuc = DanhMuc::where('dm_trangthai', 1)->get();

        return view('mon-uong.them', compact('dsDanhMuc'));
    }

    public function luu(Request $request){
        $dulieu = $request->validate([
            'dm_id'   => ['required', 'exists:danh_muc,dm_id'],
            'mon_ten' => ['required', 'string', 'max:150'],
            'mon_gia' => ['required', 'integer', 'min:0'],
        ]);

        MonUong::create($dulieu);
        return redirect('/mon-uong')->with('thanhcong', 'Đã thêm món ' . $dulieu['mon_ten'] . '.');
    }

    public function hienFormSua(MonUong $mon){
        $dsDanhMuc = DanhMuc::where('dm_trangthai', 1)->orWhere('dm_id', $mon->dm_id)->get();

        return view('mon-uong.sua', compact('mon', 'dsDanhMuc'));
    }

    public function capNhat(Request $request, MonUong $mon){
        $dulieu = $request->validate([
            'dm_id'   => ['required', 'exists:danh_muc,dm_id'],
            'mon_ten' => ['required', 'string', 'max:150'],
            'mon_gia' => ['required', 'integer', 'min:0'],
        ]);

        $mon->update($dulieu);
        return redirect('/mon-uong')->with('thanhcong', 'Đã cập nhật món ' . $mon->mon_ten . '.');
    }

    public function doiTrangThai(MonUong $mon){
        $mon->update([
            'mon_trangthai' => $mon->mon_trangthai === 1 ? 0 : 1,
        ]);

        $trangthai = $mon->mon_trangthai === 1 ? 'hiện' : 'ẩn';

        return redirect('/mon-uong')->with('thanhcong', 'Đã ' . $trangthai . ' món ' . $mon->mon_ten . '.');
    }

}
