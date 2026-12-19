@extends('layouts.auth')

@section('title', 'Đăng nhập')

@section('content')
<h4 class="text-center fw-bold mb-1">Đăng nhập hệ thống</h4>
<p class="text-center text-secondary mb-4">Hệ thống quản lý giảng viên - Trường Cao đẳng Nghề Bách khoa Hà Nội</p>

<form action="{{ route('login') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="username" class="form-label fw-semibold">Tên đăng nhập</label>
        <input type="text" name="username" id="username" value="{{ old('username') }}" placeholder="Nhập tên đăng nhập"
            class="form-control soft @error('username') is-invalid @enderror">
        @error('username')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label fw-semibold">Mật khẩu</label>
        <input type="password" name="password" id="password" placeholder="Nhập mật khẩu"
            class="form-control soft @error('password') is-invalid @enderror">
        @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-grid">
        <button type="submit" class="btn btn-hactech">Đăng nhập</button>
    </div>
</form>

<div class="text-center mt-3">
    <a href="{{ route('password.request') }}" class="text-secondary">Quên mật khẩu?</a>
    <span class="text-secondary mx-2">|</span>
    <a href="{{ route('register') }}" class="text-secondary">Đăng ký tài khoản</a>
</div>
@endsection