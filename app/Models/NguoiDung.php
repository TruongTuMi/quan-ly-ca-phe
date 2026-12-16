<?php

namespace App\Models;


use Illuminate\Foundation\Auth\User as Authenticatable;

class NguoiDung extends Authenticatable
{
    protected $table = 'nguoi_dung';
    protected $primaryKey = 'nd_id';
    public $timestamps = false;
    protected $fillable = ['nd_tendangnhap', 'nd_matkhau', 'nd_hoten', 'nd_sdt', 'nd_vaitro', 'nd_trangthai'];

    public function hoaDon(){
        return $this->hasMany(HoaDon::class, 'nd_id', 'nd_id');
    }

    protected $hidden = ['nd_matkhau'];

    protected $casts = [
        'nd_matkhau' => 'hashed',
    ];

    public function getAuthPassword(){
        return $this->nd_matkhau;
    }

    public function getAuthPasswordName(){
        return 'nd_matkhau';
    }
}
