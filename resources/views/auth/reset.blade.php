@extends('layouts.auth')

@section('title', 'Đặt lại mật khẩu')

@section('content')
<h4 class="text-center fw-bold mb-1">Đặt lại mật khẩu</h4>
<p class="text-center text-secondary mb-4">Tài khoản: <strong>{{ $user->username }}</strong> ({{ $user->name }})</p>

<form action="{{ route('password.update') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="password" class="form-label fw-semibold">Mật khẩu mới</label>
        <input type="password" name="password" id="password"
            class="form-control soft @error('password') is-invalid @enderror">
        @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password_confirmation" class="form-label fw-semibold">Nhập lại mật khẩu mới</label>
        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control soft">
    </div>

    <div class="d-grid">
        <button type="submit" class="btn btn-hactech">Đặt lại mật khẩu</button>
    </div>
</form>
@endsection