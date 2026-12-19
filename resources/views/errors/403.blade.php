@extends('layouts.app')

@section('title', 'Không có quyền truy cập')

@section('content')
<div class="card-box stat-card text-center py-5" style="max-width: 640px">
    <div class="stat-number" style="font-size: 3rem">403</div>
    <h1 class="page-title mt-2">Không có quyền truy cập</h1>
    <p class="page-subtitle">Tài khoản của bạn không được phép xem hoặc thực hiện chức năng này.</p>
    <a href="{{ route('home') }}" class="btn btn-hactech"><i class="bi bi-house"></i> Về trang Tổng quan</a>
</div>
@endsection