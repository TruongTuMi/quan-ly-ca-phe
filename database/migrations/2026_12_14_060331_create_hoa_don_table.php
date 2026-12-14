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
        Schema::create('hoa_don', function (Blueprint $table) {
            $table->increments('hd_id');
            $table->unsignedInteger('ban_id');
            $table->foreign('ban_id')->references('ban_id')->on('ban');
            $table->unsignedInteger('nd_id');
            $table->foreign('nd_id')->references('nd_id')->on('nguoi_dung');
            $table->dateTime('hd_ngaytao')->useCurrent();
            $table->dateTime('hd_ngaythanhtoan')->nullable();
            $table->unsignedInteger('hd_tongtien')->default(0);
            $table->unsignedTinyInteger('hd_trangthai')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hoa_don');
    }
};
