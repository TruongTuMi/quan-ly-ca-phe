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
        Schema::create('mon_uong', function (Blueprint $table) {
            $table->increments('mon_id');
            $table->unsignedInteger('dm_id');
            $table->foreign('dm_id')->references('dm_id')->on('danh_muc');
            $table->string('mon_ten', 150);
            $table->unsignedInteger('mon_gia');
            $table->string('mon_hinhanh', 255)->nullable();
            $table->unsignedTinyInteger('mon_trangthai')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mon_uong');
    }
};
