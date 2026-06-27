@extends('layouts.client')
@section('title','Sản phẩm')

@section('content')
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3">
        <div>
            <h2 class="fw-bold mb-1 display-5">🍪 Menu ăn vặt</h2>
            <div class="text-muted lead">Tìm nhanh món bạn thích và thêm vào giỏ.</div>
        </div>
        <a class="btn btn-outline-dark rounded-pill px-4 py-2" href="{{ route('client.cart') }}">
            <i class="bi bi-cart3 me-2 fs-5"></i> Xem giỏ hàng
        </a>
    </div>

    {{-- Category chips --}}
    <div class="d-flex gap-2 overflow-auto pb-2 mb-4">
        @foreach(($categories ?? []) as $cat)
            <a class="btn btn-light border rounded-pill snack-chip"
               href="{{ route('client.category',$cat->id_danh_muc) }}">
                {{ $cat->ten_danh_muc }}
            </a>
        @endforeach
    </div>

    {{-- Result info --}}
    @if(request('q'))
        <div class="alert alert-light border rounded-4 shadow-sm">
            <i class="bi bi-search me-2 text-snack"></i>
            Kết quả cho từ khóa: <b class="text-snack">{{ request('q') }}</b>
            <a class="ms-2 text-decoration-none text-muted" href="{{ route('client.products') }}">
                <i class="bi bi-x-circle"></i> Xóa lọc
            </a>
        </div>
    @endif

    <div class="row g-3" id="productsContainer">
        @foreach($products as $p)
            @php
                $src = $p->hinh_anh && \Illuminate\Support\Str::startsWith($p->hinh_anh, ['http://', 'https://'])
                    ? $p->hinh_anh
                    : asset('images/' . $p->hinh_anh);
                $stock = (int) ($p->warehouse->ton_kho_hien_tai ?? 0);
            @endphp

            <div class="col-6 col-md-3 fade-in">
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

                    <div class="card-body d-flex flex-column">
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

    {{-- Load More Button --}}
    @if($products->hasMorePages())
        <div class="mt-4 text-center">
            <button class="btn btn-outline-primary btn-lg rounded-pill px-4 py-2 shadow-sm hover-lift" id="loadMoreBtn"
                    onclick="loadMoreProducts({{ $products->currentPage() + 1 }})">
                <span id="loadMoreSpinner" class="spinner-border spinner-border-sm d-none me-2" role="status" aria-hidden="true"></span>
                <i class="bi bi-arrow-down-circle me-2"></i>
                <span id="loadMoreText">Tải thêm sản phẩm</span>
            </button>
        </div>
    @endif

    <script>
    let currentPage = {{ $products->currentPage() }};
    const totalPages = {{ $products->lastPage() }};
    const searchQuery = '{{ request('q', '') }}';
    
    function loadMoreProducts(page) {
        const btn = document.getElementById('loadMoreBtn');
        const spinner = document.getElementById('loadMoreSpinner');
        const btnText = document.getElementById('loadMoreText');
        
        if (!btn || page > totalPages) return;
        
        btn.disabled = true;
        spinner.classList.remove('d-none');
        btnText.textContent = 'Đang tải...';
        
        let url = '/api/products?page=' + page + '&per_page=12';
        if (searchQuery) {
            url += '&q=' + encodeURIComponent(searchQuery);
        }
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data.length > 0) {
                    // Thêm sản phẩm mới vào container
                    appendProducts(data.data);
                    currentPage = page;
                    
                    // Cập nhật button
                    if (data.pagination.has_more) {
                        btn.disabled = false;
                        btnText.textContent = 'Tải thêm sản phẩm';
                        btn.onclick = () => loadMoreProducts(page + 1);
                    } else {
                        btn.style.display = 'none'; // Ẩn button khi không còn sản phẩm
                    }
                } else {
                    btn.style.display = 'none';
                }
            })
            .catch(error => {
                console.error('Lỗi:', error);
                btn.disabled = false;
                btnText.textContent = 'Tải thêm sản phẩm';
            })
            .finally(() => {
                spinner.classList.add('d-none');
            });
    }
    
    function appendProducts(products) {
        const container = document.getElementById('productsContainer');

        products.forEach(product => {
            const stock = product.warehouse ? product.warehouse.ton_kho_hien_tai : 0;
            const imgSrc = product.hinh_anh && (product.hinh_anh.startsWith('http://') || product.hinh_anh.startsWith('https://'))
                ? product.hinh_anh
                : '/images/' + product.hinh_anh;
            const isDiscounted = product.km_phan_tram > 0;
            const finalPrice = isDiscounted ? product.gia_ban * (1 - product.km_phan_tram / 100) : product.gia_ban;

            const discountBadge = isDiscounted ?
                `<div class="position-absolute top-0 start-0 m-3 z-index-1">
                    <div class="bg-danger text-white rounded-pill px-3 py-2 fw-bold shadow-lg">
                        <i class="bi bi-fire me-1"></i>-${product.km_phan_tram}%
                    </div>
                </div>` : '';

            const statusBadges = [];
            if (isDiscounted) {
                statusBadges.push('<span class="badge rounded-pill text-bg-danger px-2 py-1"><i class="bi bi-fire me-1"></i>Giảm giá hot</span>');
            }
            if (stock <= 0) {
                statusBadges.push('<span class="badge rounded-pill text-bg-secondary px-2 py-1"><i class="bi bi-x-circle me-1"></i>Hết hàng</span>');
            } else if (stock <= 5) {
                statusBadges.push('<span class="badge rounded-pill text-bg-warning px-2 py-1"><i class="bi bi-exclamation-triangle me-1"></i>Còn ' + stock + '</span>');
            } else {
                statusBadges.push('<span class="badge rounded-pill text-bg-success px-2 py-1"><i class="bi bi-check-circle me-1"></i>Còn hàng</span>');
            }

            const priceHtml = isDiscounted ?
                `<span class="text-muted text-decoration-line-through small">${Number(product.gia_ban).toLocaleString('vi-VN')}đ</span>
                 <span class="fw-bold text-snack fs-5">${Number(finalPrice).toLocaleString('vi-VN')}đ</span>` :
                `<span class="fw-bold text-snack fs-5">${Number(product.gia_ban).toLocaleString('vi-VN')}đ</span>`;

            const cartBtn = '{{ Auth::check() ? 1 : 0 }}' == 1
                ? `<form method="POST" action="/cart/add/${product.id_san_pham}" class="flex-fill">
                    @csrf
                    <input type="hidden" name="so_luong" value="1">
                    <button class="btn btn-snack btn-sm w-100 rounded-pill" ${stock <= 0 ? 'disabled' : ''}>
                        <i class="bi bi-cart-plus me-1"></i>${stock <= 0 ? 'Hết hàng' : 'Thêm giỏ'}
                    </button>
                   </form>`
                : `<a class="btn btn-snack btn-sm rounded-pill flex-fill" href="/login">
                    <i class="bi bi-person me-1"></i>Mua
                   </a>`;

            const html = `
                <div class="col-6 col-md-4 col-lg-3 fade-in">
                    <div class="card snack-card h-100 border-0 shadow-lg rounded-4 overflow-hidden position-relative">
                        ${discountBadge}
                        <div class="position-relative overflow-hidden">
                            <a href="/san-pham/${product.id_san_pham}" class="text-decoration-none d-block">
                                <img src="${imgSrc}" class="w-100" alt="${product.ten_san_pham}"
                                     style="height: 220px; object-fit: cover;"
                                     onerror="snackImgFallback(this)">
                                <div class="position-absolute inset-0 bg-dark bg-opacity-0 hover-overlay transition-all">
                                    <div class="d-flex align-items-center justify-content-center h-100 opacity-0 hover-content">
                                        <div class="bg-white bg-opacity-90 rounded-pill px-4 py-2">
                                            <i class="bi bi-eye text-dark me-2"></i>
                                            <span class="text-dark fw-medium">Xem chi tiết</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="card-body d-flex flex-column p-3">
                            <h6 class="card-title fw-bold text-dark mb-2 line-clamp-2" style="min-height: 2.8rem;">
                                ${product.ten_san_pham}
                            </h6>
                            <div class="d-flex gap-1 mb-3 flex-wrap">
                                ${statusBadges.join('')}
                            </div>
                            <div class="mt-auto">
                                <div class="d-flex align-items-center gap-2 mb-3">
                                    ${priceHtml}
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="/san-pham/${product.id_san_pham}" class="btn btn-outline-dark btn-sm rounded-pill flex-fill">
                                        <i class="bi bi-eye me-1"></i>Chi tiết
                                    </a>
                                    ${cartBtn}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', html);
        });
    }
    </script>
@endsection
