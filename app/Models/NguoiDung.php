<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NguoiDung extends Model
{
    protected $table = 'nguoi_dung';
    protected $primaryKey = 'nd_id';
    public $timestamps = false;
    protected $fillable = ['nd_tendangnhap', 'nd_matkhau', 'nd_hoten', 'nd_sdt', 'nd_vaitro', 'nd_trangthai'];

    public function hoaDon(){
        return $this->hasMany(HoaDon::class, 'nd_id', 'nd_id');
    }
}
