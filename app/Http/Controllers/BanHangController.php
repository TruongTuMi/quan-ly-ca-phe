<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ban;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BanHangController extends Controller
{
    public function index(){
        $dsBan = Ban::orderBy('ban_id')->get();
        
        return view('ban.index', compact('dsBan'));
    }

    public function moBan(Ban $ban){
        $hoaDon = DB::transaction(function() use($ban){
            $hoaDon = $ban->hoaDon()->firstOrCreate(
                ['hd_trangthai' => 0],
                ['nd_id' => Auth::id()]
            );
            $ban->update(['ban_trangthai' => 1]);
            return $hoaDon;
        });
        return redirect('/hoa-don/' . $hoaDon->hd_id);
    }
}
