@extends('layouts.client')
@section('title','Thông tin cá nhân')

@section('content')
    <h2 class="fw-bold mb-3">Thông tin cá nhân</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('client.profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Tên hiển thị</label>
                        <input type="text" name="ten_hien_thi" class="form-control" value="{{ old('ten_hien_thi', $user->ten_hien_thi) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" name="sdt" class="form-control" value="{{ old('sdt', $user->sdt) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Link ảnh đại diện</label>
                        <input type="text" name="anh_dai_dien" class="form-control" value="{{ old('anh_dai_dien', $user->anh_dai_dien) }}">
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary">Lưu thông tin</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
