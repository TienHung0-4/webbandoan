<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\WarehouseItem;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function index(Request $request)
    {
        $query = WarehouseItem::with('product');

        if ($request->filled('keyword')) {
            $kw = $request->keyword;
            $query->whereHas('product', function ($q) use ($kw) {
                $q->where('ten_san_pham', 'like', '%' . $kw . '%')
                    ->orWhere('id_san_pham', 'like', '%' . $kw . '%');
            });
        }

        $items = $query->orderByDesc('id_san_pham')->paginate(15);

        $productIdsInWarehouse = WarehouseItem::pluck('id_san_pham');
        $productsWithoutWarehouse = Product::whereNotIn('id_san_pham', $productIdsInWarehouse)
            ->orderBy('ten_san_pham')
            ->get(['id_san_pham', 'ten_san_pham']);

        return view('admin.warehouse.index', compact('items', 'productsWithoutWarehouse'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_san_pham' => 'required|integer|exists:san_pham,id_san_pham|unique:kho,id_san_pham',
            'so_luong_nhap' => 'required|integer|min:0',
            'so_luong_ban' => 'required|integer|min:0',
        ]);

        if ((int) $request->so_luong_ban > (int) $request->so_luong_nhap) {
            return redirect()->route('admin.warehouse.index')->with('error', 'Số lượng bán không được lớn hơn số lượng nhập.');
        }

        // Đã bỏ DB::transaction vì chỉ làm việc trên duy nhất 1 bảng 'kho'
        WarehouseItem::create([
            'id_san_pham' => $request->id_san_pham,
            'so_luong_nhap' => $request->so_luong_nhap,
            'so_luong_ban' => $request->so_luong_ban,
        ]);

        return redirect()->route('admin.warehouse.index')->with('success', 'Đã thêm sản phẩm vào kho thành công.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'so_luong_nhap' => 'required|integer|min:0',
            'so_luong_ban' => 'required|integer|min:0',
        ]);

        if ((int) $request->so_luong_ban > (int) $request->so_luong_nhap) {
            return redirect()->route('admin.warehouse.index')->with('error', 'Số lượng bán không được lớn hơn số lượng nhập.');
        }

        // Đã cập nhật: Chỉ thay đổi dữ liệu trên bảng kho
        $item = WarehouseItem::findOrFail($id);
        $item->so_luong_nhap = (int) $request->so_luong_nhap;
        $item->so_luong_ban = (int) $request->so_luong_ban;
        $item->save();

        return redirect()->route('admin.warehouse.index')->with('success', 'Cập nhật tồn kho thành công.');
    }

    public function destroy($id)
    {
        $item = WarehouseItem::findOrFail($id);
        if ((int) $item->so_luong_ban > 0) {
            return redirect()->route('admin.warehouse.index')
                ->with('error', 'Không thể xóa bản ghi kho vì sản phẩm đã có lịch sử bán.');
        }

        // Đã cập nhật: Chỉ xóa bản ghi ở bảng kho, không động vào bảng sản phẩm
        $item->delete();

        return redirect()->route('admin.warehouse.index')->with('success', 'Đã xóa bản ghi tồn kho.');
    }

    public function search(Request $request)
    {
        $keyword = $request->input('keyword');
        $items = WarehouseItem::whereHas('product', function ($q) use ($keyword) {
            $q->where('ten_san_pham', 'like', '%' . $keyword . '%');
        })->with('product')->get();

        $items = $items->map(function ($item) {
            return [
                'id_san_pham' => $item->id_san_pham,
                'ten_san_pham' => $item->product->ten_san_pham ?? 'N/A',
                'so_luong_nhap' => $item->so_luong_nhap,
                'so_luong_ban' => $item->so_luong_ban,
                'ton_kho_hien_tai' => $item->ton_kho_hien_tai, // Thuộc tính tự tính (Accessor) trong Model WarehouseItem
            ];
        });

        return response()->json($items);
    }
}