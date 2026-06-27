<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Receipt;
use App\Models\ReceiptDetail;
use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ReceiptController extends Controller
{
    public function index(Request $request) 
    {
        $query = Receipt::with('supplier'); // load quan hệ luôn ở đây

        if ($request->filled('search')) {
            $kw = $request->search;
            $query->where(function($q) use ($kw) {
                $q->where('id_phieu_nhap','like','%'.$kw.'%')
                  ->orWhere('ghi_chu','like','%'.$kw.'%');
            });
        }

        // Phân trang, không dùng get()
        $receipts = $query->paginate(10);

        return view('admin.receipts.index', compact('receipts'));
    }

    public function create() 
    {
        $suppliers = Supplier::all();
        $products = Product::all();
        return view('admin.receipts.create', compact('suppliers','products'));
    }

    public function store(Request $request) 
    {
        $request->validate([
            'id_ncc'=>'required|exists:nha_cung_cap,id_ncc',
            'ngay_nhap'=>'required|date',
            'details'=>'required|array|min:1',
            'details.*.id_san_pham' => 'required|exists:san_pham,id_san_pham',
            'details.*.so_luong' => 'required|integer|min:1',
            'details.*.don_gia' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            $receipt = Receipt::create([
                'id_ncc'=>$request->id_ncc,
                'ngay_nhap'=>$request->ngay_nhap,
                'ghi_chu'=>$request->ghi_chu,
                'tong_tien'=>0
            ]);

            $tong = 0;
            foreach($request->details as $d){
                // 1. Lưu chi tiết phiếu nhập
                $ct = new ReceiptDetail([
                    'id_san_pham'=>$d['id_san_pham'],
                    'so_luong'=>$d['so_luong'],
                    'don_gia'=>$d['don_gia']
                ]);
                $receipt->receiptDetails()->save($ct);
                $tong += $d['so_luong'] * $d['don_gia'];

                // 2. TỰ ĐỘNG TĂNG SỐ LƯỢNG NHẬP TRONG BẢNG KHO (kho)
                $product = Product::find($d['id_san_pham']);
                if ($product) {
                    $warehouse = $product->warehouse; 
                    if ($warehouse) {
                        $warehouse->so_luong_nhap += (int)$d['so_luong'];
                        $warehouse->save();
                    } else {
                        \App\Models\WarehouseItem::create([
                            'id_san_pham' => $d['id_san_pham'],
                            'so_luong_nhap' => $d['so_luong'],
                            'so_luong_ban' => 0
                        ]);
                    }
                }
            }
            
            $receipt->update(['tong_tien'=>$tong]);

            DB::commit();
            return redirect()->route('admin.receipts.index')->with('success','Thêm phiếu nhập và tăng số lượng kho thành công');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Có lỗi xảy ra khi nhập hàng: ' . $e->getMessage());
        }
    }

    public function show(Receipt $receipt) 
    {
        $receipt->load('receiptDetails.product.supplier');
        return view('admin.receipts.show', compact('receipt'));
    }

    public function destroy(Receipt $receipt) 
    {
        $receipt->delete();
        return redirect()->route('admin.receipts.index')->with('success','Xóa phiếu nhập thành công');
    }
}