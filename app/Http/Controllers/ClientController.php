<?php
namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderStatusHistory;
use App\Models\WarehouseItem;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    private function baseCategories()
    {
        return Category::all();
    }

    private function syncCartCount(): void
    {
        if (!Auth::check()) {
            session(['cart_count' => 0]);
            return;
        }

        $count = CartItem::where('id_tai_khoan', Auth::id())->sum('so_luong');
        session(['cart_count' => (int) $count]);
    }

    public function home() {
        $this->syncCartCount();
        $products = Product::where('trang_thai', 1)
            ->with('warehouse')
            ->orderBy('id_san_pham','desc')
            ->take(8)
            ->get();

        $bestSellers = Product::where('trang_thai', 1)
            ->with('warehouse')
            ->whereHas('warehouse')
            ->get()
            ->sortByDesc(function ($p) {
                return (int) optional($p->warehouse)->so_luong_ban;
            })
            ->take(8)
            ->values();
        $categories = $this->baseCategories();
        return view('client.home', compact('products','bestSellers','categories'));
    }

    public function products(Request $request) {
        $this->syncCartCount();
        $query = Product::query()->where('trang_thai', 1)->with('warehouse');
        if ($request->filled('q')) {
            $query->where('ten_san_pham','like','%'.$request->q.'%');
        }
        $products = $query->paginate(12);
        $categories = $this->baseCategories();
        return view('client.products', compact('products','categories'));
    }

    public function product($id) {
        $this->syncCartCount();
        $product = Product::with('warehouse')->findOrFail($id);
        $reviews = Review::with('user')->where('id_san_pham', $id)->orderBy('created_at', 'desc')->get();
        $categories = $this->baseCategories();
        return view('client.product', compact('product','categories', 'reviews'));
    }

    public function category($id) {
        $this->syncCartCount();
        $products = Product::where('id_danh_muc',$id)
            ->where('trang_thai', 1)
            ->with('warehouse')
            ->paginate(12);
        $categories = $this->baseCategories();
        return view('client.category', compact('products','categories'));
    }

    public function cart() {
        $this->syncCartCount();
        $userId = Auth::id();

        $items = CartItem::with('product')
            ->where('id_tai_khoan', $userId)
            ->orderByDesc('id_gh')
            ->get();

        $total = $items->sum(function ($item) {
            return $item->so_luong * $item->don_gia;
        });

        $categories = $this->baseCategories();
        return view('client.cart', compact('categories', 'items', 'total'));
    }

    public function addToCart(Request $request, $id)
    {
        $request->validate([
            'so_luong' => 'nullable|integer|min:1|max:50',
        ]);

        $product = Product::where('trang_thai', 1)->findOrFail($id);
        $quantity = (int) ($request->so_luong ?? 1);
        $userId = Auth::id();

        $warehouse = WarehouseItem::where('id_san_pham', $product->id_san_pham)->first();
        $available = $warehouse ? $warehouse->ton_kho_hien_tai : 0;
        if ($available <= 0) {
            return redirect()->route('client.product', $product->id_san_pham)
                ->with('error', 'Sản phẩm hiện đã hết hàng.');
        }

        $item = CartItem::where('id_tai_khoan', $userId)
            ->where('id_san_pham', $product->id_san_pham)
            ->first();

        if ($item) {
            $newQty = $item->so_luong + $quantity;
            if ($newQty > $available) {
                return redirect()->route('client.cart')
                    ->with('error', 'Số lượng thêm vượt quá tồn kho hiện tại.');
            }
            $item->so_luong = $newQty;
            $item->don_gia = $product->gia_ban;
            $item->save();
        } else {
            if ($quantity > $available) {
                return redirect()->route('client.product', $product->id_san_pham)
                    ->with('error', 'Số lượng vượt quá tồn kho hiện tại.');
            }
            CartItem::create([
                'id_tai_khoan' => $userId,
                'id_san_pham' => $product->id_san_pham,
                'so_luong' => $quantity,
                'don_gia' => $product->gia_ban,
            ]);
        }

        $this->syncCartCount();
        return redirect()->route('client.cart')->with('success', 'Đã thêm sản phẩm vào giỏ hàng.');
    }

    public function updateCart(Request $request, $id)
    {
        $request->validate([
            'so_luong' => 'required|integer|min:1|max:50',
        ]);

        $item = CartItem::where('id_gh', $id)
            ->where('id_tai_khoan', Auth::id())
            ->firstOrFail();

        if (!$item->product || (int) $item->product->trang_thai !== 1) {
            return redirect()->route('client.cart')->with('error', 'Sản phẩm đã ngừng bán.');
        }

        $warehouse = WarehouseItem::where('id_san_pham', $item->id_san_pham)->first();
        $available = $warehouse ? $warehouse->ton_kho_hien_tai : 0;
        if ((int) $request->so_luong > $available) {
            return redirect()->route('client.cart')->with('error', 'Số lượng vượt quá tồn kho hiện tại.');
        }

        $item->so_luong = (int) $request->so_luong;
        $item->save();

        $this->syncCartCount();
        return redirect()->route('client.cart')->with('success', 'Cập nhật giỏ hàng thành công.');
    }

    public function removeCart($id)
    {
        $item = CartItem::where('id_gh', $id)
            ->where('id_tai_khoan', Auth::id())
            ->firstOrFail();

        $item->delete();
        $this->syncCartCount();

        return redirect()->route('client.cart')->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
    }

    private function resolveOnlinePaymentMeta(?string $bankCode): array
    {
        $map = [
            'MB' => [
                'label' => 'MB Bank',
                'bank_bin' => '970422',
                'account_no' => env('MB_QR_ACCOUNT_NO', ''),
                'account_name' => env('MB_QR_ACCOUNT_NAME', ''),
                'manual_qr_url' => env('MB_QR_IMAGE_URL', ''),
            ],
            'VIETIN' => [
                'label' => 'VietinBank',
                'bank_bin' => '970415',
                'account_no' => env('VIETIN_QR_ACCOUNT_NO', ''),
                'account_name' => env('VIETIN_QR_ACCOUNT_NAME', ''),
                'manual_qr_url' => env('VIETIN_QR_IMAGE_URL', ''),
            ],
            'MOMO' => [
                'label' => 'MoMo',
                'bank_bin' => null,
                'account_no' => env('MOMO_QR_ACCOUNT_NO', ''),
                'account_name' => env('MOMO_QR_ACCOUNT_NAME', ''),
                'manual_qr_url' => env('MOMO_QR_IMAGE_URL', ''),
            ],
        ];

        return $map[$bankCode ?? ''] ?? [];
    }

    public function checkout(Request $request)
    {
        $bankCodes = ['MB', 'VIETIN', 'MOMO'];

        $request->validate([
            'ho_ten_nhan' => 'required|string|max:100',
            'sdt_nhan' => ['required', 'regex:/^(0|\+84)[0-9]{9,10}$/'],
            'dia_chi_giao' => 'required|string|max:255',
            'ghi_chu' => 'nullable|string',
            'phuong_thuc_tt' => ['required', Rule::in([Order::PAYMENT_METHOD_COD, Order::PAYMENT_METHOD_ONLINE])],
            'ma_ngan_hang' => [
                'nullable',
                Rule::requiredIf($request->phuong_thuc_tt === Order::PAYMENT_METHOD_ONLINE),
                Rule::in($bankCodes),
            ],
        ]);

        $userId = Auth::id();
        $items = CartItem::with('product')
            ->where('id_tai_khoan', $userId)
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('client.cart')->with('error', 'Giỏ hàng đang trống.');
        }

        $createdOrderId = null;
        try {
            DB::transaction(function () use ($items, $request, $userId, &$createdOrderId) {
                // Kiểm tra tồn kho ngay trước khi tạo đơn để tránh vượt số lượng.
                foreach ($items as $item) {
                    $warehouse = WarehouseItem::where('id_san_pham', $item->id_san_pham)->lockForUpdate()->first();
                    $available = $warehouse ? $warehouse->ton_kho_hien_tai : 0;

                    if ($available < $item->so_luong) {
                        throw new \RuntimeException('Sản phẩm "' . ($item->product->ten_san_pham ?? '') . '" không đủ tồn kho.');
                    }
                }

                $total = $items->sum(function ($item) {
                    return $item->so_luong * $item->don_gia;
                });

                $orderData = [
                    'id_tai_khoan' => $userId,
                    'ngay_dat' => now(),
                    'tong_tien' => $total,
                    'phuong_thuc_tt' => $request->phuong_thuc_tt,
                    'trang_thai_tt' => Order::PAYMENT_STATUS_CHUA_THANH_TOAN,
                    'trang_thai' => Order::STATUS_CHO_XAC_NHAN,
                    'ho_ten_nhan' => $request->ho_ten_nhan,
                    'sdt_nhan' => $request->sdt_nhan,
                    'dia_chi_giao' => $request->dia_chi_giao,
                    'ghi_chu' => $request->ghi_chu,
                ];

                // Backward-compatible: tránh lỗi nếu DB local chưa migrate cột ma_ngan_hang.
                if (Schema::hasColumn('don_hang', 'ma_ngan_hang')) {
                    $orderData['ma_ngan_hang'] = $request->phuong_thuc_tt === Order::PAYMENT_METHOD_ONLINE
                        ? $request->ma_ngan_hang
                        : null;
                }

                $order = Order::create($orderData);
                $createdOrderId = (int) $order->id_don_hang;

                OrderStatusHistory::create([
                    'id_don_hang' => $order->id_don_hang,
                    'loai' => 'TRANG_THAI_DON',
                    'gia_tri_cu' => null,
                    'gia_tri_moi' => Order::STATUS_CHO_XAC_NHAN,
                    'ghi_chu' => 'Đơn hàng được tạo từ trang khách hàng',
                ]);

                OrderStatusHistory::create([
                    'id_don_hang' => $order->id_don_hang,
                    'loai' => 'TRANG_THAI_TT',
                    'gia_tri_cu' => null,
                    'gia_tri_moi' => Order::PAYMENT_STATUS_CHUA_THANH_TOAN,
                    'ghi_chu' => 'Khởi tạo trạng thái thanh toán',
                ]);

                foreach ($items as $item) {
                    OrderDetail::create([
                        'id_don_hang' => $order->id_don_hang,
                        'id_san_pham' => $item->id_san_pham,
                        'so_luong' => $item->so_luong,
                        'don_gia' => $item->don_gia,
                    ]);

                    $warehouse = WarehouseItem::where('id_san_pham', $item->id_san_pham)->lockForUpdate()->first();
                    if ($warehouse) {
                        $warehouse->so_luong_ban = (int) $warehouse->so_luong_ban + (int) $item->so_luong;
                        $warehouse->save();
                    }
                }

                CartItem::where('id_tai_khoan', $userId)->delete();
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('client.cart')->with('error', $e->getMessage());
        }

        $this->syncCartCount();
        if ($request->phuong_thuc_tt === Order::PAYMENT_METHOD_ONLINE && $createdOrderId) {
            return redirect()
                ->route('client.orders.payment', ['id' => $createdOrderId, 'bank' => $request->ma_ngan_hang])
                ->with('success', 'Đặt hàng thành công. Vui lòng quét QR để thanh toán.');
        }

        return redirect()->route('client.orderslist')->with('success', 'Đặt hàng thành công.');
    }

    public function orderslist() {
        $this->syncCartCount();
        $orders = Order::where('id_tai_khoan', Auth::id())
            ->orderByDesc('id_don_hang')
            ->paginate(10);

        $categories = $this->baseCategories();
        return view('client.orderslist', compact('categories', 'orders'));
    }

    public function orderDetail($id)
    {
        $this->syncCartCount();

        $order = Order::with(['chiTietDonHang.sanPham'])
            ->where('id_tai_khoan', Auth::id())
            ->findOrFail($id);

        $categories = $this->baseCategories();
        $history = $order->lichSuTrangThai()->get();
        return view('client.order-detail', compact('categories', 'order', 'history'));
    }

    public function orderPayment($id, Request $request)
    {
        $this->syncCartCount();

        $order = Order::where('id_tai_khoan', Auth::id())->findOrFail($id);
        if ($order->phuong_thuc_tt !== Order::PAYMENT_METHOD_ONLINE) {
            return redirect()->route('client.orders.detail', $id)->with('error', 'Đơn này không phải thanh toán online.');
        }

        $bankCode = null;
        if (Schema::hasColumn('don_hang', 'ma_ngan_hang')) {
            $bankCode = $order->ma_ngan_hang;
        }
        if (!$bankCode) {
            $bankCode = $request->query('bank');
        }

        $paymentMeta = $this->resolveOnlinePaymentMeta($bankCode);
        $qrUrl = null;
        if (!empty($paymentMeta['manual_qr_url'])) {
            $qrUrl = $paymentMeta['manual_qr_url'];
        } elseif (!empty($paymentMeta['bank_bin']) && !empty($paymentMeta['account_no'])) {
            $qrUrl = 'https://img.vietqr.io/image/'
                . $paymentMeta['bank_bin'] . '-' . $paymentMeta['account_no'] . '-compact2.png'
                . '?amount=' . (int) $order->tong_tien
                . '&addInfo=' . rawurlencode('THANH TOAN DON ' . $order->id_don_hang)
                . '&accountName=' . rawurlencode($paymentMeta['account_name'] ?: 'SHOP ONLINE');
        }

        $categories = $this->baseCategories();
        return view('client.order-payment', compact('categories', 'order', 'bankCode', 'paymentMeta', 'qrUrl'));
    }

    public function confirmTransfer($id)
    {
        $order = Order::where('id_tai_khoan', Auth::id())->findOrFail($id);
        if ($order->phuong_thuc_tt !== Order::PAYMENT_METHOD_ONLINE) {
            return redirect()->route('client.orders.detail', $id)->with('error', 'Đơn này không phải thanh toán online.');
        }

        if ($order->trang_thai_tt !== Order::PAYMENT_STATUS_CHUA_THANH_TOAN) {
            return redirect()->route('client.orders.detail', $id)->with('error', 'Đơn hàng đã được cập nhật trạng thái thanh toán.');
        }

        OrderStatusHistory::create([
            'id_don_hang' => $order->id_don_hang,
            'loai' => 'TRANG_THAI_TT',
            'gia_tri_cu' => $order->trang_thai_tt,
            'gia_tri_moi' => $order->trang_thai_tt,
            'ghi_chu' => 'Khách xác nhận đã chuyển khoản',
        ]);

        return redirect()->route('client.orders.detail', $id)->with('success', 'Đã ghi nhận xác nhận chuyển khoản. Shop sẽ kiểm tra và duyệt thanh toán.');
    }

    public function cancelOrder($id)
    {
        $order = Order::with('chiTietDonHang')
            ->where('id_tai_khoan', Auth::id())
            ->findOrFail($id);

        if ($order->trang_thai !== Order::STATUS_CHO_XAC_NHAN) {
            return redirect()->route('client.orderslist')->with('error', 'Đơn hàng này không thể hủy.');
        }

        DB::transaction(function () use ($order) {
            foreach ($order->chiTietDonHang as $detail) {
                $warehouse = WarehouseItem::where('id_san_pham', $detail->id_san_pham)->lockForUpdate()->first();
                if ($warehouse) {
                    $warehouse->so_luong_ban = max(0, (int) $warehouse->so_luong_ban - (int) $detail->so_luong);
                    $warehouse->save();
                }
            }

            $order->trang_thai = Order::STATUS_HUY;
            if ($order->phuong_thuc_tt === Order::PAYMENT_METHOD_ONLINE) {
                $order->trang_thai_tt = Order::PAYMENT_STATUS_HOAN_TIEN;
            }
            $order->save();

            OrderStatusHistory::create([
                'id_don_hang' => $order->id_don_hang,
                'loai' => 'TRANG_THAI_DON',
                'gia_tri_cu' => Order::STATUS_CHO_XAC_NHAN,
                'gia_tri_moi' => Order::STATUS_HUY,
                'ghi_chu' => 'Khách hàng hủy đơn',
            ]);

            if ($order->phuong_thuc_tt === Order::PAYMENT_METHOD_ONLINE) {
                OrderStatusHistory::create([
                    'id_don_hang' => $order->id_don_hang,
                    'loai' => 'TRANG_THAI_TT',
                    'gia_tri_cu' => Order::PAYMENT_STATUS_CHUA_THANH_TOAN,
                    'gia_tri_moi' => Order::PAYMENT_STATUS_HOAN_TIEN,
                    'ghi_chu' => 'Đơn online bị hủy, chờ hoàn tiền',
                ]);
            }
        });

        return redirect()->route('client.orderslist')->with('success', 'Đã hủy đơn hàng thành công.');
    }

    public function profile() {
        $this->syncCartCount();
        $categories = $this->baseCategories();
        $user = Auth::user();
        return view('client.profile', compact('categories', 'user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'ten_hien_thi' => 'required|string|max:100',
            'email' => 'required|email|unique:tai_khoan,email,' . $user->id_tai_khoan . ',id_tai_khoan',
            'sdt' => ['nullable', 'regex:/^(0|\+84)[0-9]{9,10}$/'],
            'anh_dai_dien' => 'nullable|string|max:1000',
        ]);

        $user->update([
            'ten_hien_thi' => $request->ten_hien_thi,
            'email' => $request->email,
            'sdt' => $request->sdt,
            'anh_dai_dien' => $request->anh_dai_dien,
        ]);

        return redirect()->route('client.profile')->with('success', 'Cập nhật thông tin thành công.');
    }

    public function storeReview(Request $request, $productId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $userId = Auth::id();
        if (!$userId) {
            return redirect()->back()->with('error', 'Bạn cần đăng nhập để đánh giá sản phẩm.');
        }

        // Check if user already reviewed this product
        $existingReview = Review::where('id_san_pham', $productId)
            ->where('id_user', $userId)
            ->first();

        if ($existingReview) {
            $existingReview->update([
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]);
            $message = 'Đánh giá của bạn đã được cập nhật.';
        } else {
            Review::create([
                'id_san_pham' => $productId,
                'id_user' => $userId,
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]);
            $message = 'Đánh giá của bạn đã được gửi thành công.';
        }

        return redirect()->back()->with('success', $message);
    }
}

