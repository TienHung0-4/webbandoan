@extends('layouts.client')
@section('title','Chi tiết đơn hàng')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold m-0">Chi tiết đơn #{{ $order->id_don_hang }}</h2>
        <a href="{{ route('client.orderslist') }}" class="btn btn-outline-secondary">Quay lại</a>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4"><strong>Ngày đặt:</strong> {{ $order->ngay_dat ? \Carbon\Carbon::parse($order->ngay_dat)->format('d/m/Y H:i') : '' }}</div>
                <div class="col-md-4">
                    <strong>PT thanh toán:</strong> {{ $order->phuong_thuc_tt }}
                    @if($order->phuong_thuc_tt === 'ONLINE' && $order->ma_ngan_hang)
                        ({{ $order->ma_ngan_hang }})
                    @endif
                </div>
                <div class="col-md-4"><strong>Trạng thái đơn:</strong> {{ \App\Models\Order::statusLabels()[$order->trang_thai] ?? $order->trang_thai }}</div>
                <div class="col-md-4"><strong>Trạng thái TT:</strong> {{ \App\Models\Order::paymentStatusLabels()[$order->trang_thai_tt] ?? $order->trang_thai_tt }}</div>
                <div class="col-md-4"><strong>Người nhận:</strong> {{ $order->ho_ten_nhan }}</div>
                <div class="col-md-4"><strong>SĐT:</strong> {{ $order->sdt_nhan }}</div>
                <div class="col-12"><strong>Địa chỉ:</strong> {{ $order->dia_chi_giao }}</div>
                <div class="col-12"><strong>Ghi chú:</strong> {{ $order->ghi_chu ?: 'Không có' }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="mb-3">Sản phẩm trong đơn</h5>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($order->chiTietDonHang as $item)
                        <tr>
                            <td>{{ $item->sanPham->ten_san_pham ?? 'N/A' }}</td>
                            <td>{{ number_format($item->don_gia,0,',','.') }} đ</td>
                            <td>{{ $item->so_luong }}</td>
                            <td>{{ number_format($item->so_luong * $item->don_gia,0,',','.') }} đ</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Tổng cộng</th>
                        <th>{{ number_format($order->tong_tien,0,',','.') }} đ</th>
                    </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <h5 class="mb-3">Lịch sử trạng thái</h5>
            @if($history->isEmpty())
                <p class="text-muted mb-0">Chưa có lịch sử trạng thái.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle">
                        <thead>
                        <tr>
                            <th>Thời gian</th>
                            <th>Loại</th>
                            <th>Từ</th>
                            <th>Sang</th>
                            <th>Ghi chú</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($history as $log)
                            <tr>
                                <td>{{ $log->thoi_gian ? \Carbon\Carbon::parse($log->thoi_gian)->format('d/m/Y H:i') : '' }}</td>
                                <td>{{ $log->loai === 'TRANG_THAI_DON' ? 'Trạng thái đơn' : 'Trạng thái thanh toán' }}</td>
                                <td>{{ $log->gia_tri_cu ?? '-' }}</td>
                                <td>{{ $log->gia_tri_moi }}</td>
                                <td>{{ $log->ghi_chu ?? '-' }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
