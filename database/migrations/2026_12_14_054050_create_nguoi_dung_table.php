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
        Schema::create('nguoi_dung', function (Blueprint $table) {
            $table->increments('nd_id');
            $table->string('nd_tendangnhap', 50)->unique();
            $table->string('nd_matkhau', 255);
            $table->string('nd_hoten', 100);
            $table->string('nd_sdt', 15)->nullable();
            $table->unsignedTinyInteger('nd_vaitro');
            $table->unsignedTinyInteger('nd_trangthai')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nguoi_dung');
    }
};
