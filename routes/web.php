<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| TRANG CHỦ & ĐƯỜNG DẪN CÔNG KHAI
|--------------------------------------------------------------------------
*/
Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');


/*
|--------------------------------------------------------------------------
| XÁC THỰC TÀI KHOẢN (AUTH)
|--------------------------------------------------------------------------
*/
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login');

    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'register');

    Route::post('/logout', 'logout')->middleware('auth')->name('logout');

    Route::get('/forgot-password', 'showForgotPassword')->name('password.request');
    Route::post('/send-reset-code', 'sendResetCode')->name('password.send.code');
    Route::get('/reset-password', 'showResetPasswordForm')->name('password.reset.form');
    Route::post('/confirm-reset', 'confirmResetPassword')->name('password.confirm.reset');
    Route::post('/resend-otp', 'resendOtp')->name('password.resend');

    Route::get('/auth/google/redirect', 'redirectToGoogle');
    Route::get('/auth/google/callback', 'handleGoogleCallback');
});


/*
|--------------------------------------------------------------------------
| QUẢN TRỊ VIÊN (ADMIN PANEL)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->as('admin.')
    ->group(function () {
        
        // Dashboard (số liệu + lối tắt quản lý cửa hàng)
        Route::get('/dashboard', function () {
            $taiKhoan = User::count();
            $sanPhamDangBan = Product::where('trang_thai', 1)->count();
            $donHangChoXacNhan = Order::where('trang_thai', Order::STATUS_CHO_XAC_NHAN)->count();
            $doanhThu = (float) Order::where('trang_thai_tt', Order::PAYMENT_STATUS_DA_THANH_TOAN)->sum('tong_tien');
            $doanhThuNgay = (float) Order::where('trang_thai_tt', Order::PAYMENT_STATUS_DA_THANH_TOAN)
                ->whereDate('ngay_dat', now()->toDateString())
                ->sum('tong_tien');
            $doanhThuThang = (float) Order::where('trang_thai_tt', Order::PAYMENT_STATUS_DA_THANH_TOAN)
                ->whereYear('ngay_dat', now()->year)
                ->whereMonth('ngay_dat', now()->month)
                ->sum('tong_tien');

            return view('admin.dashboard', compact(
                'taiKhoan',
                'sanPhamDangBan',
                'donHangChoXacNhan',
                'doanhThu',
                'doanhThuNgay',
                'doanhThuThang'
            ));
        })->name('dashboard');

        // Products
        Route::resource('products', ProductController::class);

        // Categories
        Route::resource('categories', CategoryController::class);

        // Suppliers
        Route::resource('suppliers', SupplierController::class);
        Route::get('/suppliers/{id}/products', [SupplierController::class, 'getProducts'])->name('suppliers.products');

        // Brands
        Route::resource('brands', BrandController::class);

        // Receipts
        Route::resource('receipts', ReceiptController::class);

        // Warehouse
        Route::resource('warehouse', WarehouseController::class);
        Route::get('/warehouse/search', [WarehouseController::class, 'search'])->name('warehouse.search');

        // Accounts
        Route::resource('accounts', AccountController::class)->except(['show']);

        // Orders
        Route::resource('orders', OrderController::class);
        Route::post('/orders/{id}/confirm-payment', [OrderController::class, 'confirmPayment'])->name('orders.confirm-payment');

        // Reports
        Route::prefix('reports')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('reports.index');
            Route::get('/doanhthu', [ReportController::class, 'doanhThu'])->name('reports.doanhthu');
            Route::get('/donhang', [ReportController::class, 'donHang'])->name('reports.donhang');
            Route::get('/tonkho', [ReportController::class, 'tonKho'])->name('reports.tonkho');
            Route::get('/banchay', [ReportController::class, 'banChay'])->name('reports.banchay');
        });
    });


/*
|--------------------------------------------------------------------------
| GIAO DIỆN KHÁCH HÀNG (CLIENT)
|--------------------------------------------------------------------------
*/
Route::get('/', [ClientController::class, 'home'])->name('client.home');
Route::get('/products', [ClientController::class, 'products'])->name('client.products');
Route::get('/product/{id}', [ClientController::class, 'product'])->name('client.product');
Route::get('/category/{id}', [ClientController::class, 'category'])->name('client.category');

Route::middleware('auth')->group(function () {
    // Giỏ hàng (Cart)
    Route::get('/cart', [ClientController::class, 'cart'])->name('client.cart');
    Route::post('/cart/add/{id}', [ClientController::class, 'addToCart'])->name('client.cart.add');
    Route::post('/cart/update/{id}', [ClientController::class, 'updateCart'])->name('client.cart.update');
    Route::delete('/cart/remove/{id}', [ClientController::class, 'removeCart'])->name('client.cart.remove');
    Route::post('/cart/checkout', [ClientController::class, 'checkout'])->name('client.cart.checkout');

    // Lịch sử và Trạng thái đơn hàng của khách hàng (LƯU TRỮ VĨNH VIỄN TẠI ĐÂY)
    Route::get('/orderslist', [ClientController::class, 'orderslist'])->name('client.orderslist');
    Route::get('/orders/{id}', [ClientController::class, 'orderDetail'])->name('client.orders.detail');
    Route::get('/orders/{id}/payment', [ClientController::class, 'orderPayment'])->name('client.orders.payment');
    Route::post('/orders/{id}/payment/confirm', [ClientController::class, 'confirmTransfer'])->name('client.orders.payment.confirm');
    Route::post('/orders/{id}/cancel', [ClientController::class, 'cancelOrder'])->name('client.orders.cancel');

    // Thông tin cá nhân
    Route::get('/profile', [ClientController::class, 'profile'])->name('client.profile');
    Route::put('/profile', [ClientController::class, 'updateProfile'])->name('client.profile.update');

    // Đánh giá sản phẩm
    Route::post('/product/{productId}/review', [ClientController::class, 'storeReview'])->name('client.product.review');
});