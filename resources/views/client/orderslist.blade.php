@extends('layouts.client')
@section('title','Đơn hàng của tôi')

@section('content')
    <h2 class="fw-bold mb-3">Danh sách đơn hàng</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($orders->isEmpty())
        <div class="alert alert-info">Bạn chưa có đơn hàng nào.</div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Thanh toán</th>
                    <th>Trạng thái TT</th>
                    <th>Trạng thái đơn</th>
                    <th>Thao tác</th>
                </tr>
                </thead>
                <tbody>
                @foreach($orders as $o)
                    <tr>
                        <td>#{{ $o->id_don_hang }}</td>
                        <td>{{ $o->ngay_dat ? \Carbon\Carbon::parse($o->ngay_dat)->format('d/m/Y H:i') : '' }}</td>
                        <td>{{ number_format($o->tong_tien,0,',','.') }} đ</td>
                        <td>{{ $o->phuong_thuc_tt }}</td>
                        <td>{{ \App\Models\Order::paymentStatusLabels()[$o->trang_thai_tt] ?? $o->trang_thai_tt }}</td>
                        <td>{{ \App\Models\Order::statusLabels()[$o->trang_thai] ?? $o->trang_thai }}</td>
                        <td class="d-flex gap-2">
                            @if($o->phuong_thuc_tt === \App\Models\Order::PAYMENT_METHOD_ONLINE
                                && $o->trang_thai_tt === \App\Models\Order::PAYMENT_STATUS_CHUA_THANH_TOAN)
                                <a href="{{ route('client.orders.payment', $o->id_don_hang) }}" class="btn btn-sm btn-outline-success">Thanh toán QR</a>
                            @endif
                            <a href="{{ route('client.orders.detail', $o->id_don_hang) }}" class="btn btn-sm btn-outline-primary">Chi tiết</a>

                            @if($o->trang_thai === \App\Models\Order::STATUS_CHO_XAC_NHAN)
                                <form action="{{ route('client.orders.cancel', $o->id_don_hang) }}" method="POST" onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn này?')">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger">Hủy đơn</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        {{ $orders->withQueryString()->links('pagination::bootstrap-5') }}
    @endif
@endsection
