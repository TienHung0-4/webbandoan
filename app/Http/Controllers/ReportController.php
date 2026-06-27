<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use DB;

class ReportController extends Controller
{
    // Trang chính index
    public function index()
    {
        return view('admin.reports.index');
    }

    // Doanh thu theo thời gian
    public function doanhThu(Request $request)
    {
        $from    = $request->input('fromDate');
        $to      = $request->input('toDate');
        $payment = $request->input('payment');

        $baseQuery = Order::query()
            ->where('trang_thai_tt', Order::PAYMENT_STATUS_DA_THANH_TOAN);

        if ($from) {
            $baseQuery->whereDate('ngay_dat', '>=', $from);
        }
        if ($to) {
            $baseQuery->whereDate('ngay_dat', '<=', $to);
        }
        if ($payment) {
            $baseQuery->where('phuong_thuc_tt', $payment);
        }

        $dailyData = (clone $baseQuery)
            ->select(
                DB::raw('DATE(ngay_dat) as ngay'),
                DB::raw('SUM(tong_tien) as doanhThu')
            )
            ->groupBy('ngay')
            ->orderBy('ngay')
            ->get();

        $monthlyData = (clone $baseQuery)
            ->select(
                DB::raw("DATE_FORMAT(ngay_dat, '%Y-%m') as thang"),
                DB::raw('SUM(tong_tien) as doanhThu')
            )
            ->groupBy('thang')
            ->orderBy('thang')
            ->get();

        $todayRevenue = (clone $baseQuery)
            ->whereDate('ngay_dat', now()->toDateString())
            ->sum('tong_tien');

        $monthRevenue = (clone $baseQuery)
            ->whereYear('ngay_dat', now()->year)
            ->whereMonth('ngay_dat', now()->month)
            ->sum('tong_tien');

        $totalRevenue = (clone $baseQuery)->sum('tong_tien');

        return view('admin.reports.partials.doanhthu', compact(
            'dailyData',
            'monthlyData',
            'todayRevenue',
            'monthRevenue',
            'totalRevenue'
        ));

    }

    // Đơn hàng theo trạng thái
    public function donHang(Request $request)
    {
        $from   = $request->input('fromDate');
        $to     = $request->input('toDate');
        $status = $request->input('orderStatus');

        $query = Order::select('trang_thai', DB::raw('COUNT(*) as soLuong'))
            ->groupBy('trang_thai');

        if ($from) {
            $query->whereDate('ngay_dat', '>=', $from);
        }
        if ($to) {
            $query->whereDate('ngay_dat', '<=', $to);
        }
        if ($status) {
            $query->where('trang_thai', $status);
        }

        $data = $query->get();

        return view('admin.reports.partials.donhang', compact('data'));
    }

    // Tồn kho
    public function tonKho(Request $request)
    {
        $products = Product::with('warehouse')->get();

        $data = $products->map(function ($p) {
            return [
                'tenSanPham'  => $p->ten_san_pham,
                'soLuongNhap' => $p->warehouse->so_luong_nhap ?? 0,
                'soLuongBan'  => $p->warehouse->so_luong_ban ?? 0,
                'tonKho'      => $p->warehouse->ton_kho_hien_tai ?? 0,
            ];
        });

        if ($request->filled('productName')) {
            $keyword = mb_strtolower($request->productName);
            $data = $data->filter(function ($row) use ($keyword) {
                return str_contains(mb_strtolower($row['tenSanPham']), $keyword);
            });
        }

        if ($request->filled('sortBy') && in_array($request->sortBy, ['tonKho', 'soLuongNhap', 'soLuongBan'])) {
            $data = $data->sortByDesc($request->sortBy)->values();
        } else {
            $data = $data->values();
        }

        return view('admin.reports.partials.tonkho', compact('data'));
    }

    // Sản phẩm bán chạy
    public function banChay(Request $request)
    {
        $from = $request->input('fromDate');
        $to   = $request->input('toDate');
        $top  = $request->input('top', 10);

        $query = Product::select(
                'san_pham.ten_san_pham',
                DB::raw('SUM(chi_tiet_don_hang.so_luong) as tongBan')
            )
            ->join('chi_tiet_don_hang', 'chi_tiet_don_hang.id_san_pham', '=', 'san_pham.id_san_pham')
            ->join('don_hang', 'don_hang.id_don_hang', '=', 'chi_tiet_don_hang.id_don_hang')
            ->groupBy('san_pham.ten_san_pham')
            ->orderByDesc('tongBan')
            ->limit($top);

        if ($from) {
            $query->whereDate('don_hang.ngay_dat', '>=', $from);
        }
        if ($to) {
            $query->whereDate('don_hang.ngay_dat', '<=', $to);
        }

        $data = $query->get();

        return view('admin.reports.partials.banchay', compact('data'));
    }
}
