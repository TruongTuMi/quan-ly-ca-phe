<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('chi_tiet_hoa_don', function (Blueprint $table) {
            $table->increments('cthd_id');
            $table->unsignedInteger('hd_id');
            $table->foreign('hd_id')->references('hd_id')->on('hoa_don');
            $table->unsignedInteger('mon_id');
            $table->foreign('mon_id')->references('mon_id')->on('mon_uong');
            $table->unsignedInteger('cthd_soluong');
            $table->unsignedInteger('cthd_dongia');
            $table->string('cthd_ghichu', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chi_tiet_hoa_don');
    }
};
