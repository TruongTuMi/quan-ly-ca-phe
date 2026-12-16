<?php

namespace Database\Seeders;

use App\Models\NguoiDung;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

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
    }
}
