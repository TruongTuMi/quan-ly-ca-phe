<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HoaDon extends Model
{
    protected $table = 'hoa_don';
    protected $primaryKey = 'hd_id';
    public $timestamps = false;
    protected $casts = [
        'hd_ngaytao' => 'datetime',
        'hd_ngaythanhtoan' => 'datetime',
    ];
    protected $fillable = ['ban_id', 'nd_id', 'hd_ngaytao', 'hd_ngaythanhtoan', 'hd_tongtien', 'hd_trangthai'];

    public function nguoiDung(){
        return $this->belongsTo(NguoiDung::class, 'nd_id', 'nd_id');
    }

    public function ban(){
        return $this->belongsTo(Ban::class, 'ban_id', 'ban_id');
    }

    public function chiTietHoaDon(){
        return $this->hasMany(ChiTietHoaDon::class, 'hd_id', 'hd_id');
    }
}
