@extends('layouts.client') {{-- Hoặc layout giao diện của khách hàng --}}
@section('content')
<div class="container mt-4">
    <h3>Lịch sử mua hàng của bạn</h3>
    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Mã Đơn Hàng</th>
                        <th>Ngày Mua</th>
                        <th>Tổng Tiền</th>
                        <th>Trạng Thái</th>
                        <th>Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>#{{ $order->id_don_hang }}</td>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ number_format($order->chiTietDonHang->sum('thanh_tien')) }} đ</td>
                        <td>
                            <span class="badge bg-info">
                                {{ \App\Models\Order::statusLabels()[$order->trang_thai] ?? $order->trang_thai }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('history.detail', $order->id_don_hang) }}" class="btn btn-sm btn-primary">Xem chi tiết</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Bạn chưa có đơn hàng nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection