<?php

namespace Database\Seeders;

use App\Models\NguoiDung;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DanhMuc;
use App\Models\Ban;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        NguoiDung::create([
            'nd_tendangnhap' => 'admin',
            'nd_matkhau' => '123456',
            'nd_hoten' => 'Quan Ly',
            'nd_vaitro' => 1,
        ]);

        $this->call(NhanVienSeeder::class);

        $cafe = DanhMuc::create(['dm_ten' => 'Cà phê']);
        DanhMuc::create(['dm_ten' => 'Trà']);
        $cafe->monUong()->create(['mon_ten' => 'Bạc xỉu', 'mon_gia' => 25000]);
        $cafe->monUong()->create(['mon_ten' => 'Cà phê đen', 'mon_gia' => 20000]);  

        for($i = 1; $i <= 6; $i++){
            Ban::create(['ban_ten' => 'Bàn ' . $i]);
        }
    }
}
