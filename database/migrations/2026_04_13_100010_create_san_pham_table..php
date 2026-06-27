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
        Schema::create('san_pham', function (Blueprint $table) {
            $table->id('id_san_pham');
            
            // Cần thêm nullable() thì mới dùng được nullOnDelete() ở bên dưới
            $table->unsignedBigInteger('id_danh_muc')->nullable();
            $table->unsignedBigInteger('id_thuong_hieu')->nullable();
            $table->unsignedBigInteger('id_nha_cung_cap')->nullable();
            
            $table->string('ten_san_pham');
            $table->text('mo_ta')->nullable();
            $table->text('hinh_anh')->nullable();
            $table->decimal('gia_ban', 12, 0)->default(0);
            $table->decimal('km_phan_tram', 5, 2)->default(0);
            $table->boolean('trang_thai')->default(1);
            $table->timestamp('ngay_tao')->useCurrent();

            // Khóa ngoại
            $table->foreign('id_danh_muc')->references('id_danh_muc')->on('danh_muc')->nullOnDelete();
            $table->foreign('id_thuong_hieu')->references('id_thuong_hieu')->on('thuong_hieu')->nullOnDelete();
            
            // Lưu ý: references('id_ncc') phải khớp chính xác với tên cột ID trong bảng nha_cung_cap
            $table->foreign('id_nha_cung_cap')->references('id_ncc')->on('nha_cung_cap')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('san_pham');
    }
};