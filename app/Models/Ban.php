<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ban extends Model
{
    protected $table = 'ban';
    protected $primaryKey = 'ban_id';
    public $timestamps = false;
    protected $fillable = ['ban_ten', 'ban_trangthai'];

    public function hoaDon(){
        return $this->hasMany(HoaDon::class, 'ban_id', 'ban_id');
    }
}
