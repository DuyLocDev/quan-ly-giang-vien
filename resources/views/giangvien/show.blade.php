@extends('layouts.app')

@section('title', $giangVien->ho_ten)

@section('content')
<a href="{{ route('giangvien.index') }}" class="text-decoration-none text-secondary">
    <i class="bi bi-arrow-left"></i> Danh sách giảng viên
</a>
<h1 class="page-title mt-2">Hồ sơ giảng viên</h1>
<p class="page-subtitle">Thông tin chi tiết của giảng viên {{ $giangVien->ma_gv }}</p>

<div class="card-box" style="max-width: 760px">
    <h4 class="mb-3">{{ $giangVien->ho_ten }}</h4>
    <table class="table mb-0">
        <tr>
            <th style="width: 200px">Mã giảng viên</th>
            <td>{{ $giangVien->ma_gv }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $giangVien->email }}</td>
        </tr>
        <tr>
            <th>Số điện thoại</th>
            <td>{{ $giangVien->so_dien_thoai }}</td>
        </tr>
        <tr>
            <th>Đơn vị</th>
            <td>{{ $giangVien->donVi->tenDayDu() }}</td>
        </tr>
        <tr>
            <th>Bằng cấp</th>
            <td>{{ $giangVien->bangCap?->ten_bang_cap ?? 'Chưa cập nhật' }}</td>
        </tr>
        <tr>
            <th>Ngày tạo hồ sơ</th>
            <td>{{ $giangVien->created_at->format('d/m/Y H:i') }}</td>
        </tr>
    </table>
    {{-- Nút Sửa, Xóa chỉ hiện với người có quyền theo GiangVienPolicy --}}
    @can('update', $giangVien)
    <div class="d-flex gap-2 mt-3">
        <a href="{{ route('giangvien.edit', $giangVien) }}" class="btn btn-outline-dark btn-sm">
            <i class="bi bi-pencil"></i> Sửa
        </a>
        <form action="{{ route('giangvien.destroy', $giangVien) }}" method="POST"
            onsubmit="return confirm('Bạn có chắc chắn muốn xóa giảng viên {{ $giangVien->ho_ten }}?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i> Xóa</button>
        </form>
    </div>
    @endcan
</div>
@endsection