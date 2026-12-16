<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonUong extends Model
{
    protected $table = 'mon_uong';
    protected $primaryKey = 'mon_id';
    public $timestamps = false;
    protected $fillable = ['dm_id', 'mon_ten', 'mon_gia', 'mon_hinhanh', 'mon_trangthai'];

    public function danhMuc(){
        return $this->belongsTo(DanhMuc::class, 'dm_id', 'dm_id');
    }

    public function chiTietHoaDon(){
        return $this->hasMany(ChiTietHoaDon::class, 'mon_id', 'mon_id');
    }
}
