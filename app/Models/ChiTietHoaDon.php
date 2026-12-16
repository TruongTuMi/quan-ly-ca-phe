<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChiTietHoaDon extends Model
{
    protected $table = 'chi_tiet_hoa_don';
    protected $primaryKey = 'cthd_id';
    public $timestamps = false;
    protected $fillable = ['hd_id', 'mon_id', 'cthd_soluong', 'cthd_dongia', 'cthd_ghichu'];

    public function hoaDon(){
        return $this->belongsTo(HoaDon::class, 'hd_id', 'hd_id');
    }

    public function monUong(){
        return $this->belongsTo(MonUong::class, 'mon_id', 'mon_id');
    }
}
