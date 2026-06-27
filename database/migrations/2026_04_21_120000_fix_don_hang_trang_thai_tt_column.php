<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * ENUM gốc chỉ 3 giá trị tiếng Việt; code cũ chèn CHUA_THANH_TOAN → lỗi 1265.
     * Đổi VARCHAR(50) để lưu đúng chuỗi + cho phép "Đã hoàn tiền".
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE don_hang MODIFY trang_thai_tt VARCHAR(50) NOT NULL DEFAULT 'Chưa thanh toán'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE don_hang MODIFY trang_thai_tt ENUM('Chưa thanh toán','Đã thanh toán','Hoàn tiền') NOT NULL DEFAULT 'Chưa thanh toán'");
    }
};
