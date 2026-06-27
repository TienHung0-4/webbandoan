@extends('layouts.admin')
@section('title','Bảng điều khiển — Snack Shop')
@section('header','Quản lý cửa hàng đồ ăn vặt')

@section('content')
<div class="container-fluid px-0">

    {{-- Tiêu đề --}}
    <div class="rounded-4 p-4 mb-4 text-white"
         style="background: linear-gradient(135deg, #ff4d4f 0%, #ff7a45 50%, #ffa940 100%);">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <h1 class="fw-bold display-6 mb-2">Snack Shop — Bảng điều khiển</h1>
                <p class="mb-0 opacity-90 fs-5">Quản lý món, đơn hàng và kho — khách xem trang chủ tại cửa hàng online.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('client.home') }}" target="_blank" rel="noopener" class="btn btn-light btn-lg rounded-pill shadow-sm">
                    <i class="fa fa-external-link-alt me-2"></i> Xem website bán hàng
                </a>
            </div>
        </div>
    </div>

    {{-- Thống kê nhanh --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 rounded-4">
                <div class="card-body">
                    <div class="text-muted small mb-1"><i class="fa fa-users text-primary me-1"></i> Tài khoản</div>
                    <div class="fs-2 fw-bold text-dark">{{ number_format($taiKhoan ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 rounded-4">
                <div class="card-body">
                    <div class="text-muted small mb-1"><i class="fa fa-box text-danger me-1"></i> Món đang bán</div>
                    <div class="fs-2 fw-bold text-dark">{{ number_format($sanPhamDangBan ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 rounded-4">
                <div class="card-body">
                    <div class="text-muted small mb-1"><i class="fa fa-bell text-warning me-1"></i> Đơn chờ xác nhận</div>
                    <div class="fs-2 fw-bold text-dark">{{ number_format($donHangChoXacNhan ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 rounded-4">
                <div class="card-body">
                    <div class="text-muted small mb-1"><i class="fa fa-coins text-success me-1"></i> Tổng doanh thu (đã thanh toán)</div>
                    <div class="fs-2 fw-bold text-success">{{ number_format($doanhThu ?? 0, 0, ',', '.') }} <small class="fs-6">đ</small></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 rounded-4">
                <div class="card-body">
                    <div class="text-muted small mb-1"><i class="fa fa-calendar-day text-info me-1"></i> Doanh thu hôm nay</div>
                    <div class="fs-4 fw-bold text-info">{{ number_format($doanhThuNgay ?? 0, 0, ',', '.') }} <small class="fs-6">đ</small></div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 rounded-4">
                <div class="card-body">
                    <div class="text-muted small mb-1"><i class="fa fa-calendar-alt text-primary me-1"></i> Doanh thu tháng này</div>
                    <div class="fs-4 fw-bold text-primary">{{ number_format($doanhThuThang ?? 0, 0, ',', '.') }} <small class="fs-6">đ</small></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Lối tắt chính — hoàn thiện quy trình bán đồ ăn vặt --}}
    <h5 class="fw-bold mb-3"><i class="fa fa-bolt text-warning me-2"></i> Thao tác nhanh</h5>
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-4">
            <a href="{{ route('admin.products.create') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 rounded-4 hover-shadow transition-all" style="transition: transform .15s ease;">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-danger text-white d-flex align-items-center justify-content-center" style="width:56px;height:56px;">
                            <i class="fa fa-plus fa-lg"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">Thêm món mới</div>
                            <div class="small text-muted">Tên, giá, ảnh, danh mục — hiện trên trang khách</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-4">
            <a href="{{ route('admin.products.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 rounded-4">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-primary text-white d-flex align-items-center justify-content-center" style="width:56px;height:56px;">
                            <i class="fa fa-list fa-lg"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">Danh sách món</div>
                            <div class="small text-muted">Sửa, ẩn/hiện, cập nhật giá</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-4">
            <a href="{{ route('admin.orders.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 rounded-4">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-warning text-dark d-flex align-items-center justify-content-center" style="width:56px;height:56px;">
                            <i class="fa fa-shopping-bag fa-lg"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">Đơn hàng</div>
                            <div class="small text-muted">Xác nhận, giao, theo dõi trạng thái</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-4">
            <a href="{{ route('admin.warehouse.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 rounded-4">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-secondary text-white d-flex align-items-center justify-content-center" style="width:56px;height:56px;">
                            <i class="fa fa-warehouse fa-lg"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">Tồn kho</div>
                            <div class="small text-muted">Theo dõi số lượng — tránh hết hàng online</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-4">
            <a href="{{ route('admin.categories.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 rounded-4">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-info text-white d-flex align-items-center justify-content-center" style="width:56px;height:56px;">
                            <i class="fa fa-tags fa-lg"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">Danh mục</div>
                            <div class="small text-muted">Nhóm món trên menu (chips trang chủ)</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-4">
            <a href="{{ route('admin.receipts.create') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 rounded-4">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-dark text-white d-flex align-items-center justify-content-center" style="width:56px;height:56px;">
                            <i class="fa fa-truck-loading fa-lg"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">Nhập hàng</div>
                            <div class="small text-muted">Phiếu nhập — tăng tồn cho món</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- Hàng phụ --}}
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="fa fa-route me-2 text-primary"></i> Quy trình gợi ý</h6>
                    <ol class="mb-0 ps-3 text-muted small">
                        <li class="mb-2"><strong class="text-dark">Danh mục &amp; thương hiệu</strong> — tạo nhóm món trước khi thêm sản phẩm.</li>
                        <li class="mb-2"><strong class="text-dark">Thêm món + ảnh</strong> — khách thấy ngay trên <a href="{{ route('client.home') }}" target="_blank" rel="noopener">trang chủ</a>.</li>
                        <li class="mb-2"><strong class="text-dark">Nhập kho / phiếu nhập</strong> — đủ tồn để khách đặt.</li>
                        <li><strong class="text-dark">Đơn hàng</strong> — xác nhận và cập nhật trạng thái giao.</li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="fa fa-link me-2 text-secondary"></i> Liên kết khác</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.brands.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">Thương hiệu</a>
                        <a href="{{ route('admin.suppliers.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">Nhà cung cấp</a>
                        <a href="{{ route('admin.receipts.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">Phiếu nhập</a>
                        <a href="{{ route('admin.accounts.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">Tài khoản</a>
                        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">Báo cáo</a>
                    </div>
                    <p class="small text-muted mt-3 mb-0">Sidebar bên trái vẫn có đầy đủ menu — trang này tập trung lối tắt cho cửa hàng đồ ăn vặt.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    a:hover .card { transform: translateY(-2px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.08)!important; }
</style>
@endsection
