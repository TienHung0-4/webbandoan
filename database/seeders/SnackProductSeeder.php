<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\WarehouseItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SnackProductSeeder extends Seeder
{
    /** Nhận diện bản ghi seed để chạy lại không trùng */
    private const SEED_MARKER = '[seed_snack]';

    public function run(): void
    {
        DB::transaction(function () {
            $this->removeOldSeedProducts();

            $supplier = Supplier::firstOrCreate(
                ['ten_ncc' => 'Snack Shop — Kho demo'],
                [
                    'dia_chi' => 'TP.HCM',
                    'sdt' => '0900000000',
                    'email' => 'kho@snackshop.local',
                    'ghi_chu' => 'Nhà cung cấp mẫu do seeder tạo',
                ]
            );

            $categories = [
                'Bánh snack' => 'Bánh quy, snack giòn.',
                'Đồ cay' => 'Cay nóng, ăn vặt mặn.',
                'Khô & sấy' => 'Khô gà, mực, trái cây sấy.',
                'Nước & trà' => 'Trà, nước giải khát.',
                'Kẹo & chocolate' => 'Kẹo dẻo, socola.',
                'Combo tiết kiệm' => 'Gói combo nhiều món.',
            ];

            $catIds = [];
            foreach ($categories as $name => $desc) {
                $c = Category::firstOrCreate(
                    ['ten_danh_muc' => $name],
                    ['mo_ta' => $desc]
                );
                $catIds[$name] = $c->id_danh_muc;
            }

            $brands = [
                ['ten_thuong_hieu' => 'Snack Shop Local', 'quoc_gia' => 'VN'],
                ['ten_thuong_hieu' => 'Oishi', 'quoc_gia' => 'VN'],
                ['ten_thuong_hieu' => 'Lay\'s', 'quoc_gia' => 'US'],
                ['ten_thuong_hieu' => 'Poca', 'quoc_gia' => 'VN'],
                ['ten_thuong_hieu' => 'Oreo', 'quoc_gia' => 'US'],
            ];

            $brandIds = [];
            foreach ($brands as $b) {
                $row = Brand::firstOrCreate(
                    ['ten_thuong_hieu' => $b['ten_thuong_hieu']],
                    ['quoc_gia' => $b['quoc_gia']]
                );
                $brandIds[] = $row->id_thuong_hieu;
            }

            $pickBrand = static function (int $i) use ($brandIds): int {
                return $brandIds[$i % count($brandIds)];
            };

            $items = [
                ['Bánh snack', 'Snack khoai tây vị BBQ', 18000, 'https://images.unsplash.com/photo-1566478989037-eec170784d0b?w=800&q=80'],
                ['Bánh snack', 'Snack vị phô mai', 22000, 'https://images.unsplash.com/photo-1621447504864-d8686e12698c?w=800&q=80'],
                ['Bánh snack', 'Bánh quy bơ', 35000, 'https://images.unsplash.com/photo-1499636136210-6f4ee9155836?w=800&q=80'],
                ['Bánh snack', 'Snack rong biển giòn', 28000, 'https://images.unsplash.com/photo-1599490659213-e2b9517b0a9c?w=800&q=80'],
                ['Đồ cay', 'Bánh tráng trộn cay', 25000, 'https://images.unsplash.com/photo-1563371351-e53ebb744a31?w=800&q=80'],
                ['Đồ cay', 'Khô bò cay', 45000, 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?w=800&q=80'],
                ['Đồ cay', 'Snack mực cay', 32000, 'https://images.unsplash.com/photo-1559339352-11d035aa65de?w=800&q=80'],
                ['Khô & sấy', 'Khô gà lá chanh', 55000, 'https://images.unsplash.com/photo-1527477397670-285b0cbedd61?w=800&q=80'],
                ['Khô & sấy', 'Mực tẩm gia vị', 48000, 'https://images.unsplash.com/photo-1565680018434-b513d5e5fd47?w=800&q=80'],
                ['Khô & sấy', 'Trái cây sấy mix', 42000, 'https://images.unsplash.com/photo-1599599810769-bcde5a160d32?w=800&q=80'],
                ['Nước & trà', 'Trà đào cam sả chai', 15000, 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=800&q=80'],
                ['Nước & trà', 'Trà sữa trân châu', 35000, 'https://images.unsplash.com/photo-1558855416-1999d15e7f4a?w=800&q=80'],
                ['Nước & trà', 'Nước chanh dây', 12000, 'https://images.unsplash.com/photo-1523677011781-c91d1bbe2f9e?w=800&q=80'],
                ['Kẹo & chocolate', 'Kẹo dẻo trái cây', 18000, 'https://images.unsplash.com/photo-1582058091505-f687a2d9e2d3?w=800&q=80'],
                ['Kẹo & chocolate', 'Chocolate viên', 40000, 'https://images.unsplash.com/photo-1549007994-cb92caebd54b?w=800&q=80'],
                ['Kẹo & chocolate', 'Kẹo cao su bạc hà', 10000, 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=800&q=80'],
                ['Combo tiết kiệm', 'Combo 1: 2 snack + 1 nước', 59000, 'https://images.unsplash.com/photo-1504754524776-8f4f37790ca0?w=800&q=80'],
                ['Combo tiết kiệm', 'Combo 2: Khô + trà', 69000, 'https://images.unsplash.com/photo-1515003197210-e0cd71829b0e?w=800&q=80'],
                ['Bánh snack', 'Snack ngô nướng', 15000, 'https://images.unsplash.com/photo-1625246333195-78d9c38ad449?w=800&q=80'],
                ['Đồ cay', 'Bim bim vị kim chi', 12000, 'https://images.unsplash.com/photo-1599490659213-e2b9517b0a9c?w=800&q=80'],
            ];

            // Ảnh dự phòng nếu URL lỗi (một ảnh snack ổn định)
            $fallbackImg = 'https://images.unsplash.com/photo-1599490659213-e2b9517b0a9c?w=800&q=80';

            foreach ($items as $idx => $row) {
                [$catName, $ten, $gia, $img] = $row;
                $moTa = 'Món ăn vặt mẫu cho cửa hàng Snack Shop. ' . self::SEED_MARKER;

                $product = Product::create([
                    'ten_san_pham' => $ten,
                    'mo_ta' => $moTa,
                    'hinh_anh' => $img ?: $fallbackImg,
                    'id_danh_muc' => $catIds[$catName],
                    'id_thuong_hieu' => $pickBrand($idx),
                    'id_nha_cung_cap' => $supplier->id_ncc,
                    'gia_ban' => $gia,
                    'km_phan_tram' => $idx % 5 === 0 ? 5 : 0,
                    'trang_thai' => 1,
                ]);

                $stock = 80 + ($idx * 7) % 120;
                WarehouseItem::where('id_san_pham', $product->id_san_pham)->update([
                    'so_luong_nhap' => $stock,
                    'so_luong_ban' => (int) ($idx % 3),
                ]);
            }
        });
    }

    private function removeOldSeedProducts(): void
    {
        $ids = Product::query()
            ->where('mo_ta', 'like', '%' . self::SEED_MARKER . '%')
            ->pluck('id_san_pham');

        if ($ids->isEmpty()) {
            return;
        }

        Product::whereIn('id_san_pham', $ids)->delete();
    }
}
