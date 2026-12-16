<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DanhMuc extends Model
{
    protected $table = 'danh_muc';
    protected $primaryKey = 'dm_id';
    public $timestamps = false;
    protected $fillable = ['dm_ten', 'dm_trangthai'];

    public function monUong(){
        return $this->hasMany(MonUong::class, 'dm_id', 'dm_id');
    }
}
