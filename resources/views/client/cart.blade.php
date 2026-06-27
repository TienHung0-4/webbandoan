@extends('layouts.client')
@section('title','Giỏ hàng')

@section('content')
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3">
        <div>
            <h2 class="fw-bold mb-1 display-5">🛒 Giỏ hàng</h2>
            <div class="text-muted lead">Kiểm tra món, số lượng và đặt hàng thật nhanh.</div>
        </div>
        <a class="btn btn-outline-dark rounded-pill px-4 py-2" href="{{ route('client.products') }}">
            <i class="bi bi-arrow-left me-2"></i> Tiếp tục mua
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success rounded-4 shadow-sm">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger rounded-4 shadow-sm">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        </div>
    @endif

    @if($items->isEmpty())
        <div class="alert alert-info rounded-4 shadow-sm text-center py-5">
            <i class="bi bi-cart-x fs-1 text-muted mb-3"></i>
            <h4 class="text-muted">Giỏ hàng đang trống</h4>
            <p class="text-muted mb-3">Hãy thêm sản phẩm vào giỏ để tiếp tục mua hàng.</p>
            <a class="btn btn-snack rounded-pill px-4" href="{{ route('client.products') }}">
                <i class="bi bi-shop me-2"></i>Mua sắm ngay
            </a>
        </div>
    @else
        <div class="table-responsive mb-4">
            <table class="table table-hover align-middle border-0 shadow-sm rounded-4 overflow-hidden">
                <thead class="table-light">
                <tr>
                    <th class="border-0 fw-bold">Sản phẩm</th>
                    <th class="border-0 fw-bold">Đơn giá</th>
                    <th class="border-0 fw-bold">Số lượng</th>
                    <th class="border-0 fw-bold">Thành tiền</th>
                    <th class="border-0 fw-bold"></th>
                </tr>
                </thead>
                <tbody>
                @foreach($items as $item)
                    <tr class="fade-in">
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $item->product && $item->product->hinh_anh ? asset('images/' . $item->product->hinh_anh) : 'data:image/svg+xml,' . urlencode('<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"50\" height=\"50\" viewBox=\"0 0 50 50\"><rect fill=\"#f0f0f0\" width=\"50\" height=\"50\"/><text x=\"25\" y=\"30\" text-anchor=\"middle\" fill=\"#999\" font-size=\"10\">Ảnh</text></svg>') }}"
                                     alt="" class="rounded-3" style="width:50px;height:50px;object-fit:cover;">
                                <div>
                                    <div class="fw-semibold">{{ $item->product->ten_san_pham ?? 'N/A' }}</div>
                                    <small class="text-muted">ID: {{ $item->id_san_pham }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="fw-bold text-snack">{{ number_format($item->don_gia,0,',','.') }} đ</td>
                        <td>
                            <form action="{{ route('client.cart.update', $item->id_gh) }}" method="POST" class="d-flex gap-2 align-items-center">
                                @csrf
                                <input type="number" name="so_luong" min="1" max="50" value="{{ $item->so_luong }}" class="form-control rounded-pill text-center" style="width:80px">
                                <button class="btn btn-outline-primary btn-sm rounded-pill">
                                    <i class="bi bi-arrow-repeat"></i>
                                </button>
                            </form>
                        </td>
                        <td class="fw-bold">{{ number_format($item->so_luong * $item->don_gia,0,',','.') }} đ</td>
                        <td>
                            <form action="{{ route('client.cart.remove', $item->id_gh) }}" method="POST" onsubmit="return confirm('Xóa sản phẩm này khỏi giỏ?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger rounded-pill">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3">
                    <h5 class="mb-0 fw-bold">📦 Thông tin nhận hàng</h5>
                    <div class="fs-4 fw-bold text-snack">Tổng: {{ number_format($total,0,',','.') }} đ</div>
                </div>
                <form action="{{ route('client.cart.checkout') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">👤 Họ tên người nhận</label>
                            <input type="text" name="ho_ten_nhan" class="form-control form-control-lg rounded-pill" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">📞 Số điện thoại</label>
                            <input type="text" name="sdt_nhan" class="form-control form-control-lg rounded-pill" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">💳 Phương thức thanh toán</label>
                            <select name="phuong_thuc_tt" id="payment_method" class="form-select form-select-lg rounded-pill" required>
                                <option value="COD">💰 Thanh toán khi nhận hàng</option>
                                <option value="ONLINE">🏦 Thanh toán online</option>
                            </select>
                        </div>
                        <div class="col-md-6 d-none" id="bank_select_wrapper">
                            <label class="form-label fw-semibold">🏦 Ngân hàng / Ví thanh toán online</label>
                            <select name="ma_ngan_hang" id="bank_code" class="form-select form-select-lg rounded-pill">
                                <option value="">-- Chọn ngân hàng --</option>
                                <option value="MB">MB Bank</option>
                                <option value="VIETIN">VietinBank</option>
                                <option value="MOMO">MoMo</option>
                            </select>
                            <div class="mt-2 small text-muted">
                                Mã thanh toán: <span class="fw-semibold text-dark" id="bank_code_preview">Chưa chọn</span>
                            </div>
                        </div>
                        <div class="col-12 d-none" id="mb_qr_wrapper">
                            <div class="border rounded-4 p-3 p-md-4 bg-light">
                                <div class="fw-bold mb-2">QR thanh toán MB Bank</div>
                                <div class="small text-muted mb-3">
                                    Quét QR để chuyển khoản đúng số tiền đơn hàng.
                                </div>
                                <div class="d-flex flex-wrap align-items-center gap-3">
                                    <img
                                        id="mb_qr_image"
                                        src=""
                                        alt="QR MB Bank"
                                        width="220"
                                        height="220"
                                        class="border rounded-3 bg-white p-2"
                                    >
                                    <div class="small text-muted">
                                        <div><strong>Ngân hàng:</strong> MB Bank</div>
                                        <div><strong>Số tiền:</strong> {{ number_format($total,0,',','.') }} đ</div>
                                        <div><strong>Nội dung CK:</strong> THANH TOAN DON HANG</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">🏠 Địa chỉ giao hàng</label>
                            <input type="text" name="dia_chi_giao" class="form-control form-control-lg rounded-pill" placeholder="Nhập địa chỉ chi tiết..." required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">📝 Ghi chú (tùy chọn)</label>
                            <textarea name="ghi_chu" class="form-control rounded-4" rows="2" placeholder="Ví dụ: giao giờ trưa, gọi trước khi đến..."></textarea>
                        </div>
                        <div class="col-12">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 bg-light rounded-4">
                                <div class="fs-5 fw-bold">Tổng thanh toán:</div>
                                <div class="fs-3 fw-bold text-snack">{{ number_format($total,0,',','.') }} đ</div>
                            </div>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-snack btn-lg w-100 rounded-pill py-3 fw-bold">
                                <i class="bi bi-check-circle me-2"></i>Đặt hàng ngay
                            </button>
                            <div class="text-center mt-2 small text-muted">
                                Bạn sẽ được chuyển đến trang xác nhận sau khi đặt hàng.
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        (function () {
            const ORDER_TOTAL = {{ (int) $total }};
            const MB_BANK_BIN = '970422';
            const MB_ACCOUNT_NO = '{{ env('MB_QR_ACCOUNT_NO', '0123456789') }}';
            const ACCOUNT_NAME = encodeURIComponent('{{ env('MB_QR_ACCOUNT_NAME', 'SNACK SHOP') }}');
            const TRANSFER_NOTE = encodeURIComponent('THANH TOAN DON HANG');

            const paymentMethodEl = document.getElementById('payment_method');
            const bankWrapperEl = document.getElementById('bank_select_wrapper');
            const bankCodeEl = document.getElementById('bank_code');
            const bankCodePreviewEl = document.getElementById('bank_code_preview');
            const mbQrWrapperEl = document.getElementById('mb_qr_wrapper');
            const mbQrImageEl = document.getElementById('mb_qr_image');

            if (!paymentMethodEl || !bankWrapperEl || !bankCodeEl || !bankCodePreviewEl || !mbQrWrapperEl || !mbQrImageEl) {
                return;
            }

            const getMbQrUrl = () => {
                return `https://img.vietqr.io/image/${MB_BANK_BIN}-${MB_ACCOUNT_NO}-compact2.png?amount=${ORDER_TOTAL}&addInfo=${TRANSFER_NOTE}&accountName=${ACCOUNT_NAME}`;
            };

            const updatePaymentUi = () => {
                const isOnline = paymentMethodEl.value === 'ONLINE';
                const isMbSelected = bankCodeEl.value === 'MB';

                bankWrapperEl.classList.toggle('d-none', !isOnline);
                bankCodeEl.required = isOnline;

                if (!isOnline) {
                    bankCodeEl.value = '';
                    bankCodePreviewEl.textContent = 'Chưa chọn';
                    mbQrWrapperEl.classList.add('d-none');
                    return;
                }

                bankCodePreviewEl.textContent = bankCodeEl.value || 'Chưa chọn';

                if (isMbSelected) {
                    mbQrImageEl.src = getMbQrUrl();
                    mbQrWrapperEl.classList.remove('d-none');
                    return;
                }

                mbQrWrapperEl.classList.add('d-none');
            };

            paymentMethodEl.addEventListener('change', updatePaymentUi);
            bankCodeEl.addEventListener('change', () => {
                bankCodePreviewEl.textContent = bankCodeEl.value || 'Chưa chọn';
            });

            updatePaymentUi();
        })();
    </script>
@endpush
