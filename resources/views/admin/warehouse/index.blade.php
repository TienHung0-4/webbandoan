@extends('layouts.admin')
@section('title','Quản lý kho')
@section('header','Quản lý kho')

@section('content')
<div class="card mt-3">

    {{-- Header --}}
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="m-0 text-primary fw-bold">Quản lý kho</h5>

        <div class="d-flex gap-2">
            <form method="GET" action="{{ route('admin.warehouse.index') }}" class="d-flex gap-2">
                <input type="text"
                       name="keyword"
                       class="form-control"
                       placeholder="Tìm theo tên hoặc mã SP..."
                       value="{{ request('keyword') }}">
                <button class="btn btn-outline-primary">Tìm</button>
            </form>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addWarehouseModal">
                Thêm tồn kho
            </button>
        </div>
    </div>

    {{-- Nội dung --}}
    <div class="card-body p-0">
        @if(session('success'))
            <div class="alert alert-success m-2">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger m-2">{{ session('error') }}</div>
        @endif

        {{-- Cảnh báo tồn kho thấp --}}
        @php
            $lowStockWarnings = $items->filter(fn($item) => $item->ton_kho_hien_tai < 10);
        @endphp

        @if($lowStockWarnings->count() > 0)
            <div class="alert alert-danger m-2">
                <strong>Cảnh báo tồn kho thấp!</strong>
                <ul class="mt-2 mb-0">
                    @foreach($lowStockWarnings as $item)
                        <li>[ID: {{ $item->id_san_pham }}] {{ $item->product->ten_san_pham }} – còn 
                            <strong>{{ $item->ton_kho_hien_tai }}</strong> sản phẩm
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <table class="table table-hover table-striped m-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Sản phẩm</th>
                    <th>Số lượng nhập</th>
                    <th>Số lượng bán</th>
                    <th>Tồn kho hiện tại</th>
                    <th width="200">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr class="{{ $item->ton_kho_hien_tai < 10 ? 'table-danger' : '' }}">
                        <td>{{ $item->id_san_pham }}</td>
                        <td>{{ $item->product->ten_san_pham }}</td>
                        <td>{{ $item->so_luong_nhap }}</td>
                        <td>{{ $item->so_luong_ban }}</td>
                        <td>{{ $item->ton_kho_hien_tai }}</td>
                        <td class="d-flex gap-2">
                            <button
                                class="btn btn-sm btn-outline-warning"
                                data-bs-toggle="modal"
                                data-bs-target="#editWarehouseModal{{ $item->id_san_pham }}">
                                Sửa
                            </button>
                            @if((int) $item->so_luong_ban > 0)
                                <button class="btn btn-sm btn-outline-secondary" disabled title="Đã có lịch sử bán, không thể xóa">Xóa</button>
                            @else
                                <form action="{{ route('admin.warehouse.destroy', $item->id_san_pham) }}" method="POST"
                                      onsubmit="return confirm('Bạn chắc chắn muốn xóa bản ghi kho này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Xóa</button>
                                </form>
                            @endif
                        </td>
                    </tr>

                    <div class="modal fade" id="editWarehouseModal{{ $item->id_san_pham }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('admin.warehouse.update', $item->id_san_pham) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title">Cập nhật tồn kho - {{ $item->product->ten_san_pham }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Số lượng nhập</label>
                                            <input type="number" min="0" name="so_luong_nhap" class="form-control" value="{{ $item->so_luong_nhap }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Số lượng bán</label>
                                            <input type="number" min="0" name="so_luong_ban" class="form-control" value="{{ $item->so_luong_ban }}" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                        <button class="btn btn-primary" type="submit">Lưu</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr><td colspan="6" class="text-center">Không có dữ liệu</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Phân trang --}}
    <div class="card-footer">
        {{ $items->appends(request()->all())->links('pagination::bootstrap-5') }}
    </div>
</div>

<div class="modal fade" id="addWarehouseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.warehouse.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Thêm sản phẩm vào kho</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Sản phẩm</label>
                        <select name="id_san_pham" class="form-select" required>
                            <option value="">-- Chọn sản phẩm chưa có kho --</option>
                            @foreach($productsWithoutWarehouse as $p)
                                <option value="{{ $p->id_san_pham }}">[{{ $p->id_san_pham }}] {{ $p->ten_san_pham }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số lượng nhập</label>
                        <input type="number" min="0" name="so_luong_nhap" class="form-control" value="0" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Số lượng bán</label>
                        <input type="number" min="0" name="so_luong_ban" class="form-control" value="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button class="btn btn-primary" type="submit">Thêm</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
