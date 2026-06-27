@extends('layouts.client')
@section('title', 'Thanh toán đơn hàng')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold m-0">Thanh toán đơn #{{ $order->id_don_hang }}</h2>
        <a href="{{ route('client.orders.detail', $order->id_don_hang) }}" class="btn btn-outline-secondary">Chi tiết đơn</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="border rounded-4 bg-light p-3 text-center">
                        @if($qrUrl)
                            <img src="{{ $qrUrl }}" alt="QR thanh toán" class="img-fluid rounded-3 border bg-white p-2" style="max-width: 260px;">
                        @else
                            <div class="text-muted py-5">Chưa có QR cho phương thức này.</div>
                        @endif
                    </div>
                </div>
                <div class="col-lg-8">
                    <h5 class="fw-bold mb-3">Thông tin chuyển khoản</h5>
                    <div class="mb-2"><strong>Ngân hàng/ví:</strong> {{ $paymentMeta['label'] ?? ($bankCode ?: 'Chưa xác định') }}</div>
                    <div class="mb-2"><strong>Số tiền:</strong> {{ number_format($order->tong_tien, 0, ',', '.') }} đ</div>
                    <div class="mb-2"><strong>Nội dung CK:</strong> THANH TOAN DON {{ $order->id_don_hang }}</div>
                    @if(!empty($paymentMeta['account_no']))
                        <div class="mb-2"><strong>Số tài khoản:</strong> {{ $paymentMeta['account_no'] }}</div>
                    @endif
                    @if(!empty($paymentMeta['account_name']))
                        <div class="mb-2"><strong>Chủ tài khoản:</strong> {{ $paymentMeta['account_name'] }}</div>
                    @endif

                    @if(!$qrUrl)
                        <div class="alert alert-warning mt-3 mb-0">
                            Bạn cần cấu hình QR/tài khoản nhận tiền trong file <code>.env</code> để hiện mã quét.
                        </div>
                    @endif

                    @if($order->trang_thai_tt === \App\Models\Order::PAYMENT_STATUS_CHUA_THANH_TOAN)
                        <form action="{{ route('client.orders.payment.confirm', $order->id_don_hang) }}" method="POST" class="mt-3">
                            @csrf
                            <button class="btn btn-success">Tôi đã chuyển khoản</button>
                        </form>
                        <div class="small text-muted mt-2">Sau khi bấm, shop sẽ kiểm tra và xác nhận thanh toán cho đơn.</div>
                    @else
                        <div class="alert alert-success mt-3 mb-0">Đơn đã được cập nhật trạng thái thanh toán.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
