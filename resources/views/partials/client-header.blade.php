<header class="border-bottom bg-white" style="z-index:1100">
    <div class="container py-3">
        <div class="row align-items-center gy-3">
            <div class="col-lg-3 col-md-4 d-flex align-items-center">
                <a href="{{ route('client.home') }}" class="text-decoration-none">
                    <span class="fw-bold text-dark" style="font-size:24px;">🍪 Snack Shop</span>
                </a>
            </div>
            <div class="col-lg-5 col-md-8">
                <form action="{{ route('client.products') }}" method="GET" class="position-relative">
                    <input type="text" name="q" class="form-control form-control-lg rounded-pill ps-5"
                           placeholder="Tìm kiếm sản phẩm..." value="{{ request('q') }}">
                    <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                </form>
            </div>
            <div class="col-lg-4 col-md-12 d-flex flex-wrap justify-content-lg-end gap-3 align-items-center">
                <a href="{{ route('client.cart') }}" class="text-dark position-relative btn btn-light rounded-pill px-3 py-2 shadow-sm hover-lift">
                    <i class="bi bi-cart3 fs-5 me-2"></i>
                    <span class="d-none d-md-inline fw-medium">Giỏ hàng</span>
                    @if(session('cart_count',0) > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger fs-6 fw-bold px-2 py-1">
                            {{ session('cart_count') }}
                            <span class="visually-hidden">sản phẩm</span>
                        </span>
                    @endif
                </a>

                @guest
                    <a href="/login" class="btn btn-outline-dark rounded-pill px-3 py-2 d-flex align-items-center gap-2 text-decoration-none hover-lift">
                        <i class="bi bi-person-circle fs-5"></i>
                        <span class="d-none d-md-inline fw-medium">Đăng nhập</span>
                    </a>
                @else
                    <div class="dropdown">
                        <a href="#" class="d-block btn btn-light rounded-circle p-0 shadow-sm hover-lift" data-bs-toggle="dropdown" aria-expanded="false" style="width:50px;height:50px;">
                            <img src="{{ Auth::user()->anh_dai_dien ?? 'data:image/svg+xml,' . urlencode('<svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 50 50"><circle cx="25" cy="25" r="25" fill="#f0f0f0"/><circle cx="25" cy="18" r="8" fill="#ccc"/><path d="M10 45c0-11 9-20 20-20s20 9 20 20" fill="#ccc"/></svg>') }}"
                                 alt="Avatar" width="50" height="50"
                                 class="rounded-circle object-fit-cover">
                        </a>
                        <div class="dropdown-menu dropdown-menu-end p-3 shadow-lg rounded-4 border-0" style="min-width:320px;">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <img src="{{ Auth::user()->anh_dai_dien ?? 'data:image/svg+xml,' . urlencode('<svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 50 50"><circle cx="25" cy="25" r="25" fill="#f0f0f0"/><circle cx="25" cy="18" r="8" fill="#ccc"/><path d="M10 45c0-11 9-20 20-20s20 9 20 20" fill="#ccc"/></svg>') }}"
                                     alt="" width="60" height="60" class="rounded-circle border border-3 border-light">
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ Auth::user()->ten_hien_thi ?? Auth::user()->name }}</h6>
                                    <small class="text-muted">{{ Auth::user()->email }}</small>
                                </div>
                            </div>
                            <hr class="my-3">
                            <a href="{{ route('client.profile') }}" class="btn btn-outline-primary w-100 mb-2 rounded-pill">
                                <i class="bi bi-person me-2"></i> Thông tin cá nhân
                            </a>
                            <a href="{{ route('client.orderslist') }}" class="btn btn-outline-secondary w-100 mb-3 rounded-pill">
                                <i class="bi bi-bag-check me-2"></i> Đơn hàng của tôi
                            </a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger w-100 rounded-pill">
                                    <i class="bi bi-box-arrow-right me-2"></i> Đăng xuất
                                </button>
                            </form>
                        </div>
                    </div>
                @endguest
            </div>
        </div>
    </div>

    {{-- Menu danh mục --}}
    <nav class="bg-light border-top border-bottom py-2">
        <div class="container">
            <div class="overflow-auto">
                <ul class="nav flex-nowrap gap-3 align-items-center text-center">
                    @foreach($categories ?? [] as $cat)
                        <li class="nav-item">
                            <a class="nav-link text-dark fw-semibold text-uppercase px-3"
                               href="{{ route('client.category',$cat->id_danh_muc) }}">
                                {{ $cat->ten_danh_muc }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </nav>
</header>
