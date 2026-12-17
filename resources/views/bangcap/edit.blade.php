@extends('layouts.app')

@section('title', 'Sửa bằng cấp')

@section('content')
<h1 class="page-title">Sửa bằng cấp</h1>
<p class="page-subtitle">Danh mục bằng cấp của giảng viên</p>

<div class="card-box" style="max-width: 520px">
    <form action="{{ route('bangcap.update', $bangCap) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="ten_bang_cap" class="form-label">Tên bằng cấp <span class="text-danger">*</span></label>
        <input type="text" name="ten_bang_cap" id="ten_bang_cap" value="{{ old('ten_bang_cap', $bangCap->ten_bang_cap) }}"
            class="form-control soft @error('ten_bang_cap') is-invalid @enderror">
        @error('ten_bang_cap')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('bangcap.index') }}" class="btn btn-outline-secondary">Hủy</a>
            <button type="submit" class="btn btn-hactech">Cập nhật</button>
        </div>
    </form>
</div>
@endsection