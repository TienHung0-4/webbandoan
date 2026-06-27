<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Snack Shop - Đồ Ăn Vặt')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .object-fit-cover{object-fit:cover}
        :root{
            --snack-red:#ff4d4f;
            --snack-orange:#ff7a45;
            --snack-yellow:#ffd700;
            --snack-bg:#fff7e6;
            --snack-light:#fff9f0;
            --snack-dark:#2d3748;
            --shadow-light: 0 2px 8px rgba(0,0,0,0.1);
            --shadow-medium: 0 4px 16px rgba(0,0,0,0.15);
            --shadow-heavy: 0 8px 32px rgba(0,0,0,0.2);
        }
        * {
            transition: all 0.3s ease;
        }
        body {
            background: linear-gradient(135deg, #fff9f0 0%, #ffffff 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .btn-snack {
            background: linear-gradient(135deg, var(--snack-red) 0%, var(--snack-orange) 100%);
            border: none;
            color: #fff;
            box-shadow: var(--shadow-light);
            transform: translateY(0);
        }
        .btn-snack:hover {
            background: linear-gradient(135deg, #e33b3d 0%, #e66a3d 100%);
            transform: translateY(-2px);
            box-shadow: var(--shadow-medium);
            color: #fff;
        }
        .text-snack {
            color: var(--snack-red) !important;
        }
        .snack-hero {
            background: radial-gradient(1200px circle at 10% 10%, var(--snack-bg) 0%, #ffffff 55%, #fff1f0 100%);
            border: 1px solid rgba(0,0,0,.06);
            position: relative;
            overflow: hidden;
            min-height: 520px;
            display: flex;
            align-items: center;
        }
        .snack-hero .hero-image {
            min-height: 420px;
            max-height: 520px;
        }
        .hover-lift {
            transition: all 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important;
        }
        .hover-overlay {
            transition: all 0.3s ease;
        }
        .hover-content {
            transition: all 0.3s ease;
        }
        .snack-card:hover .hover-overlay {
            background-color: rgba(0,0,0,0.3) !important;
        }
        .snack-card:hover .hover-content {
            opacity: 1 !important;
        }
        .inset-0 {
            top: 0; right: 0; bottom: 0; left: 0;
        }
        .z-index-1 {
            z-index: 1;
        }
        .backdrop-blur {
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        .transition-all {
            transition: all 0.3s ease;
        }
        .bg-opacity-20 {
            --bs-bg-opacity: 0.2;
        }
        .bg-opacity-90 {
            --bs-bg-opacity: 0.9;
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .flex-fill {
            flex: 1 1 auto;
        }
        .snack-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,77,79,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translate(-50%, -50%) rotate(0deg); }
            50% { transform: translate(-50%, -50%) rotate(180deg); }
        }
        .snack-card {
            border: none;
            border-radius: 16px;
            box-shadow: var(--shadow-light);
            overflow: hidden;
            background: white;
            transition: all 0.3s ease;
            position: relative;
        }
        .snack-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-heavy);
        }
        .snack-card img {
            height: 210px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .snack-card:hover img {
            transform: scale(1.05);
        }
        .snack-chip {
            white-space: nowrap;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        .snack-chip:hover {
            background: var(--snack-red) !important;
            color: white !important;
            border-color: var(--snack-red);
            transform: scale(1.05);
        }
        .badge {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        .form-control:focus {
            border-color: var(--snack-red);
            box-shadow: 0 0 0 0.2rem rgba(255, 77, 79, 0.25);
        }
        .btn-outline-dark:hover {
            background: var(--snack-dark);
            border-color: var(--snack-dark);
        }
        .card {
            border-radius: 12px;
            box-shadow: var(--shadow-light);
        }
        .rounded-pill {
            border-radius: 50rem !important;
        }
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-medium) !important;
        }
        .bg-gradient-danger {
            background: linear-gradient(135deg, #ff4d4f 0%, #ff7875 100%);
        }
        .bg-gradient-warning {
            background: linear-gradient(135deg, #ffd666 0%, #ffe58f 100%);
        }
        .bg-gradient-success {
            background: linear-gradient(135deg, #52c41a 0%, #73d13d 100%);
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Rating Stars */
        .rating-stars {
            display: flex;
            gap: 5px;
        }
        .star-label {
            cursor: pointer;
            font-size: 24px;
            color: #ddd;
            transition: color 0.2s;
        }
        .star-label:hover,
        .star-label:hover ~ .star-label {
            color: #ffd700;
        }
        input[type="radio"]:checked ~ .star-label {
            color: #ffd700;
        }
        input[type="radio"]:checked ~ .star-label ~ .star-label {
            color: #ddd;
        }
        .rating-display .bi {
            font-size: 16px;
        }
    </style>
</head>
<body>
    {{-- Fallback ảnh an toàn: tránh onerror lặp vô hạn khi placeholder file không tồn tại (gây xoay/giật trình duyệt) --}}
    <script>
        window.snackImgFallback = function (el) {
            el.onerror = null;
            el.src = 'data:image/svg+xml,' + encodeURIComponent(
                '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600" viewBox="0 0 800 600">' +
                '<rect fill="#fff7e6" width="800" height="600"/>' +
                '<text x="400" y="300" text-anchor="middle" dominant-baseline="middle" fill="#c9c9c9" font-size="22" font-family="system-ui,sans-serif">Ảnh</text>' +
                '</svg>'
            );
        };
    </script>
    {{-- Header --}}
    @include('partials.client-header')

    {{-- Nội dung chính --}}
    <main class="py-4">
        <div class="container">
            @yield('content')
        </div>
    </main>

    {{-- Footer --}}
    @include('partials.client-footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Rating Stars Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ratingStars = document.querySelectorAll('.rating-stars input[type="radio"]');
            ratingStars.forEach(radio => {
                radio.addEventListener('change', function() {
                    const stars = this.parentElement.querySelectorAll('.star-label');
                    stars.forEach(star => star.style.color = '#ddd');
                    let currentStar = this.nextElementSibling;
                    while (currentStar) {
                        if (currentStar.classList.contains('star-label')) {
                            currentStar.style.color = '#ffd700';
                        }
                        currentStar = currentStar.nextElementSibling;
                    }
                });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
