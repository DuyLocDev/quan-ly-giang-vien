@extends('layouts.auth')

@section('title', 'Quên mật khẩu')

@section('content')
<h4 class="text-center fw-bold mb-1">Quên mật khẩu</h4>
<p class="text-center text-secondary mb-4">Nhập email và số điện thoại trong hồ sơ giảng viên để xác minh</p>

<form action="{{ route('password.verify') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="email" class="form-label fw-semibold">Email</label>
        <input type="text" name="email" id="email" value="{{ old('email') }}"
            class="form-control soft @error('email') is-invalid @enderror">
        @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="so_dien_thoai" class="form-label fw-semibold">Số điện thoại</label>
        <input type="text" name="so_dien_thoai" id="so_dien_thoai" value="{{ old('so_dien_thoai') }}"
            class="form-control soft @error('so_dien_thoai') is-invalid @enderror">
        @error('so_dien_thoai')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-grid">
        <button type="submit" class="btn btn-hactech">Xác minh</button>
    </div>
</form>

<p class="text-center mt-3 mb-0"><a href="{{ route('login') }}" class="text-secondary">Quay lại đăng nhập</a></p>
@endsection