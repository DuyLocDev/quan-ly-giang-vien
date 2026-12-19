@extends('layouts.auth')

@section('title', 'Đăng ký')

@section('content')
<h4 class="text-center fw-bold mb-1">Đăng ký tài khoản</h4>
<p class="text-center text-secondary mb-4">Dùng email đã được Khoa cập nhật trong hồ sơ giảng viên</p>

<form action="{{ route('register') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="username" class="form-label fw-semibold">Tên đăng nhập</label>
        <input type="text" name="username" id="username" value="{{ old('username') }}"
            class="form-control soft @error('username') is-invalid @enderror">
        @error('username')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label fw-semibold">Email giảng viên</label>
        <input type="text" name="email" id="email" value="{{ old('email') }}"
            class="form-control soft @error('email') is-invalid @enderror">
        @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label fw-semibold">Mật khẩu</label>
        <input type="password" name="password" id="password"
            class="form-control soft @error('password') is-invalid @enderror">
        @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password_confirmation" class="form-label fw-semibold">Nhập lại mật khẩu</label>
        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control soft">
    </div>

    <div class="d-grid">
        <button type="submit" class="btn btn-hactech">Đăng ký</button>
    </div>
</form>

<p class="text-center mt-3 mb-0">Đã có tài khoản? <a href="{{ route('login') }}" class="text-secondary">Đăng nhập</a></p>
@endsection