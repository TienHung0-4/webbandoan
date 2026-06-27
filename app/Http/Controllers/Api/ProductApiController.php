<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    /**
     * Lấy danh sách sản phẩm (tự động từ database)
     * 
     * GET /api/products?page=1&per_page=12&category_id=1&brand_id=1
     */
    public function index(Request $request)
    {
        $query = Product::query()->where('trang_thai', 1)->with('warehouse', 'category', 'brand');

        // Lọc theo danh mục
        if ($request->filled('category_id')) {
            $query->where('id_danh_muc', $request->category_id);
        }

        // Lọc theo thương hiệu
        if ($request->filled('brand_id')) {
            $query->where('id_thuong_hieu', $request->brand_id);
        }

        // Lọc theo tìm kiếm
        if ($request->filled('q')) {
            $query->where('ten_san_pham', 'like', '%' . $request->q . '%');
        }

        $perPage = $request->get('per_page', 12);
        $products = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $products->items(),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'total_pages' => $products->lastPage(),
                'total_items' => $products->total(),
                'per_page' => $products->perPage(),
                'has_more' => $products->hasMorePages()
            ]
        ]);
    }

    /**
     * Lấy chi tiết một sản phẩm
     * 
     * GET /api/products/{id}
     */
    public function show($id)
    {
        $product = Product::with('warehouse', 'category', 'brand', 'supplier')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    }

    /**
     * Tìm kiếm sản phẩm theo từ khóa
     * 
     * GET /api/products/search/{keyword}
     */
    public function search($keyword, Request $request)
    {
        $query = Product::where('trang_thai', 1)
            ->where(function ($q) use ($keyword) {
                $q->where('ten_san_pham', 'like', '%' . $keyword . '%')
                  ->orWhere('mo_ta', 'like', '%' . $keyword . '%');
            })
            ->with('warehouse', 'category', 'brand');

        $perPage = $request->get('per_page', 12);
        $products = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'keyword' => $keyword,
            'data' => $products->items(),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'total_pages' => $products->lastPage(),
                'total_items' => $products->total(),
                'per_page' => $products->perPage(),
                'has_more' => $products->hasMorePages()
            ]
        ]);
    }
}
