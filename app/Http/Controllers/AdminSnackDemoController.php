<?php

namespace App\Http\Controllers;

use Database\Seeders\SnackProductSeeder;
use Illuminate\Http\Request;
use Throwable;

class AdminSnackDemoController extends Controller
{
    /**
     * Nhập danh mục + món mẫu từ trang quản trị (cùng bảng san_pham / kho như thêm tay).
     */
    public function importSnackCatalog(Request $request)
    {
        try {
            (new SnackProductSeeder)->run();
        } catch (Throwable $e) {
            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Không nhập được món mẫu: ' . $e->getMessage());
        }

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Đã nhập danh mục, nhà cung cấp, thương hiệu và các món mẫu vào CSDL. Kiểm tra mục Sản phẩm hoặc trang khách.');
    }
}
