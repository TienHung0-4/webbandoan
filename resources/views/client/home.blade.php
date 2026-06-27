@extends('layouts.client')
@section('title','Trang chủ')

@section('content')
  {{-- HERO --}}
  <div class="snack-hero rounded-4 p-4 p-md-5 mb-5 shadow-sm overflow-hidden fade-in">
    <div class="row align-items-center g-4">
      <div class="col-lg-6 col-md-12">
        <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill bg-white shadow-sm mb-3">
          <span class="badge text-bg-danger">🔥 Hot</span>
          <span class="small text-muted">Snack ngon mỗi ngày</span>
        </div>

        <h1 class="fw-bold mb-2 display-4">Đồ ăn vặt siêu ngon</h1>
        <p class="text-muted mb-4 lead">
          Thỏa mãn cơn thèm với đồ ăn vặt hấp dẫn. Chọn món ngon phù hợp khẩu vị và tâm trạng của bạn.
        </p>

        <div class="d-flex gap-2 flex-wrap">
          <a class="btn btn-snack btn-lg rounded-pill px-4" href="{{ route('client.products') }}">
            <i class="bi bi-cart-plus me-2"></i>Mua ngay
          </a>
          <a class="btn btn-outline-dark btn-lg rounded-pill px-4" href="{{ route('client.products') }}">
            <i class="bi bi-eye me-2"></i>Xem sản phẩm
          </a>
        </div>

        <div class="row g-2 mt-4">
          <div class="col-6 col-lg-3">
            <div class="p-3 bg-white rounded-4 border shadow-sm hover-lift text-center">
              <b class="text-snack">🚚 Giao hàng nhanh</b>
              <div class="small text-muted">Linh hoạt 30 phút</div>
            </div>
          </div>
          <div class="col-6 col-lg-3">
            <div class="p-3 bg-white rounded-4 border shadow-sm hover-lift text-center">
              <b class="text-snack">🎁 Combo</b>
              <div class="small text-muted">Tiết kiệm đến 30%</div>
            </div>
          </div>
          <div class="col-6 col-lg-3">
            <div class="p-3 bg-white rounded-4 border shadow-sm hover-lift text-center">
              <b class="text-snack">💰 COD</b>
              <div class="small text-muted">Thanh toán dễ dàng</div>
            </div>
          </div>
          <div class="col-6 col-lg-3">
            <div class="p-3 bg-white rounded-4 border shadow-sm hover-lift text-center">
              <b class="text-snack">⭐ Uy tín</b>
              <div class="small text-muted">Chất lượng đảm bảo</div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6 col-md-12 d-flex justify-content-center justify-content-lg-end">
        <div class="hero-image w-100 rounded-4 overflow-hidden shadow-sm" style="max-width: 520px;">
          <img class="w-100 h-100" src="/images/Snack ngô nướng.webp"
               alt="Snack hero"
               style="object-fit:cover; min-height:420px;"
               onerror="snackImgFallback(this)">
        </div>
      </div>
    </div>
  </div>

  {{-- CATEGORY CHIPS --}}
  <div class="d-flex align-items-end justify-content-between mb-3">
    <h2 class="fw-bold mb-0">Danh mục</h2>
    <a class="text-decoration-none" href="{{ route('client.products') }}">Xem tất cả</a>
  </div>

  <div class="d-flex gap-2 overflow-auto pb-2 mb-5">
    @foreach(($categories ?? []) as $cat)
      <a class="btn btn-light border rounded-pill snack-chip"
         href="{{ route('client.category',$cat->id_danh_muc) }}">
        {{ $cat->ten_danh_muc }}
      </a>
    @endforeach
  </div>

  {{-- DEAL BANNERS --}}
  <div class="row g-3 mb-5">
    <div class="col-md-4">
      <div class="p-4 rounded-4 bg-gradient-danger text-white shadow-lg hover-lift text-center">
        <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
          <span class="fs-4">🔥</span>
          <div class="fw-bold h4 mb-0">Deal siêu ngon</div>
        </div>
        <div class="opacity-75 small mb-3">Ưu đãi hấp dẫn cho đồ ăn vặt hôm nay</div>
        <a class="btn btn-light rounded-pill px-3" href="{{ route('client.products') }}">
          <i class="bi bi-fire me-1"></i>Xem deal
        </a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="p-4 rounded-4 bg-gradient-warning text-dark shadow-lg hover-lift text-center">
        <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
          <span class="fs-4">🎁</span>
          <div class="fw-bold h4 mb-0">Combo snack hấp dẫn</div>
        </div>
        <div class="opacity-75 small mb-3">Chọn combo tiện lợi, giá tốt</div>
        <a class="btn btn-dark rounded-pill px-3" href="{{ route('client.products') }}">
          <i class="bi bi-gift me-1"></i>Chọn combo
        </a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="p-4 rounded-4 bg-gradient-success text-white shadow-lg hover-lift text-center">
        <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
          <span class="fs-4">⭐</span>
          <div class="fw-bold h4 mb-0">Bán chạy</div>
        </div>
        <div class="opacity-75 small mb-3">Món ăn vặt được khách yêu thích nhất</div>
        <a class="btn btn-light rounded-pill px-3" href="#best-sellers">
          <i class="bi bi-star me-1"></i>Xem ngay
        </a>
      </div>
    </div>
  </div>

  {{-- NEW PRODUCTS --}}
  <div class="d-flex align-items-end justify-content-between mb-3">
    <h2 class="fw-bold mb-0">Sản phẩm mới</h2>
    <a class="text-decoration-none" href="{{ route('client.products') }}">Xem sản phẩm</a>
  </div>

  <div class="row g-3 mb-5">
    @foreach($products as $p)
      @php
        $src = $p->hinh_anh && \Illuminate\Support\Str::startsWith($p->hinh_anh, ['http://', 'https://'])
          ? $p->hinh_anh
          : asset('images/' . $p->hinh_anh);
        $stock = (int) ($p->warehouse->ton_kho_hien_tai ?? 0);
      @endphp

      <div class="col-6 col-md-3">
        <div class="card snack-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
          <a href="{{ route('client.product',$p->id_san_pham) }}" class="text-decoration-none position-relative">
            <img src="{{ $src }}" class="w-100" alt="{{ $p->ten_san_pham }}"
                 onerror="snackImgFallback(this)">
            @if($p->km_phan_tram > 0)
              <div class="position-absolute top-0 end-0 m-2">
                <span class="badge bg-danger rounded-pill px-2 py-1">
                  -{{ $p->km_phan_tram }}%
                </span>
              </div>
            @endif
          </a>

          <div class="card-body d-flex flex-column" style="min-height: 250px;">
            <h6 class="card-title fw-bold text-dark mb-2 line-clamp-2">{{ $p->ten_san_pham }}</h6>

            <div class="d-flex gap-1 mb-2 flex-wrap">
              @if($p->km_phan_tram > 0)
                <span class="badge rounded-pill text-bg-danger">
                  <i class="bi bi-fire"></i> Giảm giá
                </span>
              @endif
              @if($stock <= 0)
                <span class="badge rounded-pill text-bg-secondary">
                  <i class="bi bi-x-circle"></i> Hết hàng
                </span>
              @else
                <span class="badge rounded-pill text-bg-success">
                  <i class="bi bi-check-circle"></i> Còn {{ $stock }}
                </span>
              @endif
            </div>

            <div class="mt-auto">
              <div class="d-flex align-items-center gap-2 mb-2">
                @if($p->km_phan_tram > 0)
                  <span class="text-muted text-decoration-line-through small">
                    {{ number_format($p->gia_ban, 0, ',', '.') }}đ
                  </span>
                  <span class="fw-bold text-snack">
                    {{ number_format($p->gia_ban * (1 - $p->km_phan_tram / 100), 0, ',', '.') }}đ
                  </span>
                @else
                  <span class="fw-bold text-snack">
                    {{ number_format($p->gia_ban, 0, ',', '.') }}đ
                  </span>
                @endif
              </div>

              @auth
                <form method="POST" action="{{ route('client.cart.add',$p->id_san_pham) }}">
                  @csrf
                  <input type="hidden" name="so_luong" value="1">
                  <button class="btn btn-snack w-100 rounded-pill btn-sm" @disabled($stock <= 0)>
                    <i class="bi bi-cart-plus me-1"></i>
                    @if($stock <= 0) Hết hàng @else Thêm giỏ @endif
                  </button>
                </form>
              @else
                <a class="btn btn-snack w-100 rounded-pill btn-sm" href="{{ route('login') }}">
                  <i class="bi bi-person me-1"></i>Đăng nhập để mua
                </a>
              @endauth
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  {{-- BEST SELLERS --}}
  <hr class="my-5">
  <div id="best-sellers" class="d-flex align-items-end justify-content-between mb-3">
    <h2 class="fw-bold mb-0">Top bán chạy</h2>
    <a class="text-decoration-none" href="{{ route('client.products') }}">Xem tất cả</a>
  </div>

  <div class="row g-3">
    @foreach(($bestSellers ?? collect()) as $p)
      @php
        $src = $p->hinh_anh && \Illuminate\Support\Str::startsWith($p->hinh_anh, ['http://', 'https://'])
          ? $p->hinh_anh
          : asset('images/' . $p->hinh_anh);
        $sold = (int) ($p->warehouse->so_luong_ban ?? 0);
        $stock = (int) ($p->warehouse->ton_kho_hien_tai ?? 0);
      @endphp

      <div class="col-6 col-md-3">
        <div class="card snack-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
          <a href="{{ route('client.product',$p->id_san_pham) }}" class="text-decoration-none position-relative">
            <img src="{{ $src }}" class="w-100" alt="{{ $p->ten_san_pham }}"
                 onerror="snackImgFallback(this)">
            @if($p->km_phan_tram > 0)
              <div class="position-absolute top-0 end-0 m-2">
                <span class="badge bg-danger rounded-pill px-2 py-1">
                  -{{ $p->km_phan_tram }}%
                </span>
              </div>
            @endif
          </a>
          <div class="card-body d-flex flex-column" style="min-height: 250px;">
            <div class="d-flex gap-1 mb-2 flex-wrap">
              <span class="badge rounded-pill text-bg-success">Best</span>
              <span class="badge rounded-pill text-bg-dark">Đã bán {{ $sold }}</span>
              @if($stock <= 0)
                <span class="badge rounded-pill text-bg-secondary">
                  <i class="bi bi-x-circle"></i> Hết hàng
                </span>
              @else
                <span class="badge rounded-pill text-bg-success">
                  <i class="bi bi-check-circle"></i> Còn {{ $stock }}
                </span>
              @endif
            </div>

            <h6 class="card-title fw-bold text-dark mb-2 line-clamp-2" style="min-height:40px">{{ $p->ten_san_pham }}</h6>

            <div class="mt-auto">
              <div class="d-flex align-items-center gap-2 mb-2">
                @if($p->km_phan_tram > 0)
                  <span class="text-muted text-decoration-line-through small">
                    {{ number_format($p->gia_ban, 0, ',', '.') }}đ
                  </span>
                  <span class="fw-bold text-snack">
                    {{ number_format($p->gia_ban * (1 - $p->km_phan_tram / 100), 0, ',', '.') }}đ
                  </span>
                @else
                  <span class="fw-bold text-snack">
                    {{ number_format($p->gia_ban, 0, ',', '.') }}đ
                  </span>
                @endif
              </div>

              @auth
                <form method="POST" action="{{ route('client.cart.add',$p->id_san_pham) }}">
                  @csrf
                  <input type="hidden" name="so_luong" value="1">
                  <button class="btn btn-snack w-100 rounded-pill btn-sm" @disabled($stock <= 0)>
                    <i class="bi bi-cart-plus me-1"></i>
                    @if($stock <= 0) Hết hàng @else Thêm giỏ @endif
                  </button>
                </form>
              @else
                <a class="btn btn-snack w-100 rounded-pill btn-sm" href="{{ route('login') }}">
                  <i class="bi bi-person me-1"></i>Đăng nhập để mua
                </a>
              @endauth
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
@endsection