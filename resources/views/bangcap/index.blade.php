@extends('layouts.app')

@section('title', 'Bằng cấp')

@section('content')
<div class="d-flex justify-content-between align-items-start">
    <div>
        <h1 class="page-title">Bằng cấp</h1>
        <p class="page-subtitle">Danh mục bằng cấp của giảng viên</p>
    </div>
    <a href="{{ route('bangcap.create') }}" class="btn btn-hactech"><i class="bi bi-plus-lg"></i> Thêm bằng cấp</a>
</div>

<div class="card-box" style="max-width: 760px">
    <table class="table table-gv mb-0">
        <thead>
            <tr>
                <th style="width: 70px">STT</th>
                <th>Tên bằng cấp</th>
                <th style="width: 150px">Số giảng viên</th>
                <th class="text-center" style="width: 110px">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bangCaps as $bangCap)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $bangCap->ten_bang_cap }}</td>
                <td>{{ $bangCap->giang_viens_count }}</td>
                <td class="text-center text-nowrap">
                    <a href="{{ route('bangcap.edit', $bangCap) }}" class="action-icon text-dark" title="Sửa"><i class="bi bi-pencil"></i></a>
                    <form action="{{ route('bangcap.destroy', $bangCap) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Bạn có chắc chắn muốn xóa bằng cấp này?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-link p-0 action-icon text-danger" title="Xóa"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center text-secondary py-4">Chưa có bằng cấp nào.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection