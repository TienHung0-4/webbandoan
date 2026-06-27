@extends('layouts.client')
@section('title',$product->ten_san_pham)

@section('content')
    @if(session('error'))
        <div class="alert alert-danger rounded-4">{{ session('error') }}</div>
    @endif

    <div class="row">
        <div class="col-md-5">
            @php
                $src = $product->hinh_anh && \Illuminate\Support\Str::startsWith($product->hinh_anh, ['http://', 'https://'])
                    ? $product->hinh_anh
                    : asset('images/' . $product->hinh_anh);
                $stock = (int) ($product->warehouse->ton_kho_hien_tai ?? 0);
            @endphp
            <img src="{{ $src }}" class="img-fluid rounded-4 shadow"
                 onerror="snackImgFallback(this)">
        </div>
        <div class="col-md-7">
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-2">
                <div>
                    <h2 class="fw-bold mb-2">{{ $product->ten_san_pham }}</h2>
                    <div class="d-flex gap-2 align-items-center mb-2">
                        <div class="text-snack fw-bold fs-4">{{ number_format($product->gia_ban,0,',','.') }} đ</div>
                        @if($stock <= 0)
                            <span class="badge rounded-pill text-bg-secondary">Hết hàng</span>
                        @else
                            <span class="badge rounded-pill text-bg-warning">Còn {{ $stock }}</span>
                        @endif
                    </div>
                </div>
                <a class="btn btn-outline-dark rounded-pill" href="{{ route('client.products') }}">
                    <i class="bi bi-arrow-left me-1"></i> Quay lại menu
                </a>
            </div>

            <div class="text-muted mb-3">
                {{ $product->mo_ta ?: 'Món ăn vặt “must-try” cho hôm nay. Thử một lần là ghiền.' }}
            </div>

            @auth
                <form action="{{ route('client.cart.add', $product->id_san_pham) }}" method="POST" class="d-flex flex-wrap gap-2 align-items-center">
                    @csrf
                    <div style="width:140px">
                        <input type="number" name="so_luong" min="1" max="50" value="1" class="form-control form-control-lg rounded-pill">
                    </div>
                    <button class="btn btn-snack btn-lg rounded-pill" @disabled($stock <= 0)>
                        <i class="bi bi-cart-plus me-1"></i> Thêm vào giỏ
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-snack btn-lg rounded-pill">Đăng nhập để mua hàng</a>
            @endauth

            <hr class="my-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="p-3 border rounded-4 bg-light h-100">
                        <b>Gợi ý ăn ngon</b>
                        <div class="small text-muted">Ăn ngon hơn khi dùng kèm đồ uống.</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border rounded-4 bg-light h-100">
                        <b>Đóng gói</b>
                        <div class="small text-muted">Gọn gàng, dễ mang đi.</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border rounded-4 bg-light h-100">
                        <b>Giao nhanh</b>
                        <div class="small text-muted">Tùy khu vực & thời điểm.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="mt-5">
        <h3 class="mb-4">Đánh giá sản phẩm</h3>

        @auth
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Viết đánh giá của bạn</h5>
                    <form action="{{ route('client.product.review', $product->id_san_pham) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Đánh giá (1-5 sao)</label>
                            <div class="rating-stars">
                                @for($i = 5; $i >= 1; $i--)
                                    <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" class="d-none">
                                    <label for="star{{ $i }}" class="star-label">
                                        <i class="bi bi-star"></i>
                                    </label>
                                @endfor
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="comment" class="form-label">Bình luận (tùy chọn)</label>
                            <textarea class="form-control" id="comment" name="comment" rows="3" placeholder="Chia sẻ trải nghiệm của bạn về sản phẩm này..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Gửi đánh giá</button>
                    </form>
                </div>
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                <a href="{{ route('login') }}">Đăng nhập</a> để đánh giá sản phẩm.
            </div>
        @endauth

        @if($reviews->count() > 0)
            <div class="reviews-list">
                @foreach($reviews as $review)
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <strong>{{ $review->user->ten_hien_thi ?? $review->user->name }}</strong>
                                    <div class="rating-display">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="bi {{ $i <= $review->rating ? 'bi-star-fill text-warning' : 'bi-star text-muted' }}"></i>
                                        @endfor
                                    </div>
                                </div>
                                <small class="text-muted">{{ $review->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                            @if($review->comment)
                                <p class="mb-0">{{ $review->comment }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center text-muted py-4">
                <i class="bi bi-chat-square-text fs-1 mb-2"></i>
                <p>Chưa có đánh giá nào cho sản phẩm này.</p>
            </div>
        @endif
    </div>
@endsection
