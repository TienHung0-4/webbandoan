<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lich_su_trang_thai_don_hang', function (Blueprint $table) {
            $table->id('id_lich_su');
            $table->unsignedBigInteger('id_don_hang');
            $table->string('loai', 30);
            $table->string('gia_tri_cu')->nullable();
            $table->string('gia_tri_moi');
            $table->text('ghi_chu')->nullable();
            $table->timestamp('thoi_gian')->useCurrent();

            $table->foreign('id_don_hang')
                ->references('id_don_hang')
                ->on('don_hang')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lich_su_trang_thai_don_hang');
    }
};
