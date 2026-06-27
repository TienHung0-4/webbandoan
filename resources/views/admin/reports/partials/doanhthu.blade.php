@extends('layouts.admin')
@section('title','Doanh thu theo thời gian')
@section('header','Doanh thu theo thời gian')

@section('content')
<div class="container-fluid py-3">

    {{-- Thanh chọn loại thống kê --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <label class="form-label fw-bold">Loại thống kê</label>
            <select id="reportType" class="form-select">
                <option value="{{ route('admin.reports.doanhthu') }}" selected>Doanh thu theo thời gian</option>
                <option value="{{ route('admin.reports.donhang') }}">Đơn hàng theo trạng thái</option>
                <option value="{{ route('admin.reports.tonkho') }}">Xuất – Nhập – Tồn kho</option>
                <option value="{{ route('admin.reports.banchay') }}">Sản phẩm bán chạy</option>
            </select>
        </div>
    </div>

    {{-- Bộ lọc --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.doanhthu') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Từ ngày</label>
                    <input type="date" name="fromDate" class="form-control" value="{{ request('fromDate') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Đến ngày</label>
                    <input type="date" name="toDate" class="form-control" value="{{ request('toDate') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Phương thức thanh toán</label>
                    <select name="payment" class="form-select">
                        <option value="">-- Tất cả --</option>
                        <option value="COD" {{ request('payment')=='COD'?'selected':'' }}>COD</option>
                        <option value="ONLINE" {{ request('payment')=='ONLINE'?'selected':'' }}>Online</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">Lọc</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Chart --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Doanh thu hôm nay (đã thanh toán)</div>
                    <div class="fs-4 fw-bold text-success">{{ number_format($todayRevenue, 0, ',', '.') }} đ</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Doanh thu tháng này (đã thanh toán)</div>
                    <div class="fs-4 fw-bold text-primary">{{ number_format($monthRevenue, 0, ',', '.') }} đ</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Tổng doanh thu cửa hàng (đã thanh toán)</div>
                    <div class="fs-4 fw-bold text-dark">{{ number_format($totalRevenue, 0, ',', '.') }} đ</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="fw-bold mb-3">📊 Doanh thu theo ngày (đơn đã thanh toán)</h5>
            @if($dailyData->isEmpty())
                <div class="alert alert-warning">Không có dữ liệu</div>
            @else
                <canvas id="doanhThuChart" style="max-height:350px; width:100%;"></canvas>
            @endif
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">📅 Doanh thu theo tháng</h5>
            @if($monthlyData->isEmpty())
                <div class="alert alert-warning mb-0">Không có dữ liệu</div>
            @else
                <canvas id="doanhThuMonthChart" style="max-height:320px; width:100%;"></canvas>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
    // Điều hướng khi đổi loại thống kê
    const select = document.getElementById('reportType');
    select.addEventListener('change', e => {
        window.location.href = e.target.value;
    });

    // Chart
    const ctx = document.getElementById('doanhThuChart');
    if(ctx){
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($dailyData->pluck('ngay')) !!},
                datasets: [{
                    label:'Doanh thu',
                    data:{!! json_encode($dailyData->pluck('doanhThu')) !!},
                    borderColor:'#0d6efd',
                    backgroundColor:'rgba(13,110,253,0.2)',
                    fill:true,
                    tension:0.3 // đường cong mượt hơn
                }]
            },
            options: {
                responsive:true,
                maintainAspectRatio:false, // cho phép kiểm soát tỷ lệ
                aspectRatio:2,             // tỷ lệ rộng/cao để biểu đồ gọn lại
                plugins:{ legend:{ position:'top' } },
                scales:{
                    y:{ beginAtZero:true }
                }
            }
        });
    }

    const monthCtx = document.getElementById('doanhThuMonthChart');
    if(monthCtx){
        new Chart(monthCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($monthlyData->pluck('thang')) !!},
                datasets: [{
                    label:'Doanh thu theo tháng',
                    data:{!! json_encode($monthlyData->pluck('doanhThu')) !!},
                    backgroundColor:'rgba(25, 135, 84, 0.55)',
                    borderColor:'#198754',
                    borderWidth:1
                }]
            },
            options: {
                responsive:true,
                maintainAspectRatio:false,
                plugins:{ legend:{ position:'top' } },
                scales:{ y:{ beginAtZero:true } }
            }
        });
    }
});
</script>
@endsection
