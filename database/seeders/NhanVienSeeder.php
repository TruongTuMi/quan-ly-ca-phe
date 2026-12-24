<?php

namespace Database\Seeders;

use App\Models\NguoiDung;
use Illuminate\Database\Seeder;

class NhanVienSeeder extends Seeder
{
    public function run(): void
    {
        // firstOrCreate: đã có tài khoản thì không tạo thêm
        NguoiDung::firstOrCreate(
            ['nd_tendangnhap' => 'nhanvien'],
            ['nd_matkhau' => '123456', 'nd_hoten' => 'Nhan Vien', 'nd_vaitro' => 2]
        );
    }
}
