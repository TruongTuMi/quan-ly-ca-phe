<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MonUong;

class MonUongController extends Controller
{
    public function index(){
        $dsMon = MonUong::with('danhMuc')->orderBy('mon_id')->get();

        return view('mon-uong.index', compact('dsMon'));
    }
    
}
