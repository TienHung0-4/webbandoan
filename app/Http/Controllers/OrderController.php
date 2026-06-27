<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Order;
use App\Models\OrderStatusHistory;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['taiKhoan'])
            ->withExists('lichSuKhachBaoChuyenKhoan as khach_da_bao_chuyen_khoan');

        if ($request->filled('status')) {
            $query->where('trang_thai', $request->status);
        }

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('ho_ten_nhan', 'like', "%{$keyword}%")
                  ->orWhere('sdt_nhan', 'like', "%{$keyword}%")
                  ->orWhere('id_don_hang', $keyword);
            });
        }

        $orders = $query->orderByDesc('id_don_hang')->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with(['taiKhoan', 'chiTietDonHang.sanPham'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function edit($id)
    {
        $order = Order::findOrFail($id);
        $statuses = Order::statusLabels();
        $paymentStatuses = Order::paymentStatusLabels();
        return view('admin.orders.edit', compact('order', 'statuses', 'paymentStatuses'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $oldStatus = $order->trang_thai;
        $oldPaymentStatus = $order->trang_thai_tt;

        $paymentValues = [
            Order::PAYMENT_STATUS_CHUA_THANH_TOAN,
            Order::PAYMENT_STATUS_DA_THANH_TOAN,
            Order::PAYMENT_STATUS_HOAN_TIEN,
            Order::PAYMENT_STATUS_DA_HOAN_TIEN,
            'CHUA_THANH_TOAN', 'DA_THANH_TOAN', 'HOAN_TIEN', 'DA_HOAN_TIEN',
        ];

        $request->validate([
            'trang_thai' => 'required',
            'trang_thai_tt' => ['required', Rule::in($paymentValues)],
        ]);

        $order->update([
            'trang_thai' => $request->trang_thai,
            'trang_thai_tt' => $request->trang_thai_tt,
            'ghi_chu' => $request->ghi_chu
        ]);

        if ($oldStatus !== $request->trang_thai) {
            OrderStatusHistory::create([
                'id_don_hang' => $order->id_don_hang,
                'loai' => 'TRANG_THAI_DON',
                'gia_tri_cu' => $oldStatus,
                'gia_tri_moi' => $request->trang_thai,
                'ghi_chu' => 'Cập nhật bởi quản trị viên',
            ]);
        }

        if ($oldPaymentStatus !== $request->trang_thai_tt) {
            OrderStatusHistory::create([
                'id_don_hang' => $order->id_don_hang,
                'loai' => 'TRANG_THAI_TT',
                'gia_tri_cu' => $oldPaymentStatus,
                'gia_tri_moi' => $request->trang_thai_tt,
                'ghi_chu' => 'Cập nhật bởi quản trị viên',
            ]);
        }

        return redirect()->route('admin.orders.index')->with('success', 'Cập nhật đơn hàng thành công');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Xóa đơn hàng thành công');
    }

    public function confirmPayment($id)
    {
        $order = Order::findOrFail($id);
        if ($order->phuong_thuc_tt !== Order::PAYMENT_METHOD_ONLINE) {
            return redirect()->route('admin.orders.index')->with('error', 'Chỉ xác nhận thanh toán cho đơn ONLINE.');
        }

        if ($order->trang_thai_tt === Order::PAYMENT_STATUS_DA_THANH_TOAN) {
            return redirect()->route('admin.orders.index')->with('success', 'Đơn hàng này đã ở trạng thái Đã thanh toán.');
        }

        $oldPaymentStatus = $order->trang_thai_tt;
        $order->trang_thai_tt = Order::PAYMENT_STATUS_DA_THANH_TOAN;
        $order->save();

        OrderStatusHistory::create([
            'id_don_hang' => $order->id_don_hang,
            'loai' => 'TRANG_THAI_TT',
            'gia_tri_cu' => $oldPaymentStatus,
            'gia_tri_moi' => Order::PAYMENT_STATUS_DA_THANH_TOAN,
            'ghi_chu' => 'Quản trị viên xác nhận đã nhận tiền',
        ]);

        return redirect()->route('admin.orders.index')->with('success', 'Đã xác nhận thanh toán thành công.');
    }
}
