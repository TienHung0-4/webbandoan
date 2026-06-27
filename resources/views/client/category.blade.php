@extends('layouts.client')
@section('title','Danh mục sản phẩm')

@section('content')
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3">
        <div>
            <h2 class="fw-bold mb-1">Món theo danh mục</h2>
            <div class="text-muted">Chọn món và thêm vào giỏ trong 1 chạm.</div>
        </div>
        <a class="btn btn-outline-dark rounded-pill" href="{{ route('client.products') }}">
            <i class="bi bi-arrow-left me-1"></i> Quay lại menu
        </a>
    </div>

    <div class="row g-3">
        @forelse($products as $p)
            @php
                $src = $p->hinh_anh && \Illuminate\Support\Str::startsWith($p->hinh_anh, ['http://', 'https://'])
                    ? $p->hinh_anh
                    : asset('images/' . $p->hinh_anh);
                $stock = (int) ($p->warehouse->ton_kho_hien_tai ?? 0);
            @endphp

            <div class="col-6 col-md-3">
                <div class="card snack-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    @php
                        // keep $src from above
                    @endphp
                    <a href="{{ route('client.product',$p->id_san_pham) }}" class="text-decoration-none">
                        <img src="{{ $src }}" class="w-100" alt="{{ $p->ten_san_pham }}"
                             onerror="snackImgFallback(this)">
                    </a>
                    <div class="card-body">
                        <div class="d-flex gap-1 mb-2">
                            <span class="badge rounded-pill text-bg-danger">Hot</span>
                            @if($stock <= 0)
                                <span class="badge rounded-pill text-bg-secondary">Hết hàng</span>
                            @else
                                <span class="badge rounded-pill text-bg-warning">Còn {{ $stock }}</span>
                            @endif
                        </div>
                        <h6 class="fw-semibold mb-2" style="min-height:40px">{{ $p->ten_san_pham }}</h6>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="text-snack fw-bold">{{ number_format($p->gia_ban,0,',','.') }} đ</div>
                            <a href="{{ route('client.product',$p->id_san_pham) }}" class="btn btn-outline-dark btn-sm rounded-pill">
                                Chi tiết
                            </a>
                        </div>
                        @auth
                            <form method="POST" action="{{ route('client.cart.add',$p->id_san_pham) }}">
                                @csrf
                                <input type="hidden" name="so_luong" value="1">
                                <button class="btn btn-snack w-100 rounded-pill btn-sm" @disabled($stock <= 0)>
                                    Thêm vào giỏ
                                </button>
                            </form>
                        @else
                            <a class="btn btn-snack w-100 rounded-pill btn-sm" href="{{ route('login') }}">Đăng nhập để mua</a>
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-muted">Không có sản phẩm nào trong danh mục này.</p>
            </div>
        @endforelse
    </div>

    {{-- Phân trang --}}
    {{ $products->links('pagination::bootstrap-5') }}
@endsection
