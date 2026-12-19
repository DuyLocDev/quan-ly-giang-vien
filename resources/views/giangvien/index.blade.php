@extends('layouts.app')

@section('title', 'Quản lý giảng viên')

@section('content')
<div class="d-flex justify-content-between align-items-start">
    <div>
        <h1 class="page-title">Quản lý giảng viên</h1>
        <p class="page-subtitle">Quản lý thông tin giảng viên và nhân viên</p>
    </div>
    {{-- Chỉ người có quyền thêm (admin) mới thấy nút --}}
    @can('create', App\Models\GiangVien::class)
    <a href="{{ route('giangvien.create') }}" class="btn btn-hactech">
        <i class="bi bi-plus-lg"></i> Thêm giảng viên
    </a>
    @endcan
</div>

<div class="card-box">
    {{-- Một form GET chứa cả ô tìm kiếm và bộ lọc để các điều kiện dùng đồng thời --}}
    <form action="{{ route('giangvien.index') }}" method="GET">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-semibold mb-0">Danh sách giảng viên</h6>
            <div class="input-group" style="max-width: 280px">
                <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                <input type="text" name="tu_khoa" value="{{ $tuKhoa }}" class="form-control soft" placeholder="Tìm kiếm theo tên, email...">
            </div>
        </div>

        <div class="border rounded-3 p-3 mb-3 bg-light-subtle">
            <div class="row g-3 align-items-end">
                <div class="col-auto pb-2"><i class="bi bi-funnel fs-5 text-secondary"></i></div>
                <div class="col-md-3">
                    <label class="form-label small text-secondary mb-1">Mã GV</label>
                    <input type="text" name="ma_gv" value="{{ $maGv }}" class="form-control soft" placeholder="VD: GV001">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-secondary mb-1">Đơn vị</label>
                    <select name="donvi_id" class="form-select soft">
                        <option value="">Tất cả đơn vị</option>
                        @foreach ($khoas as $khoa)
                        <option value="{{ $khoa->id }}" {{ $donViId == $khoa->id ? 'selected' : '' }}>{{ $khoa->ten_don_vi }}</option>
                        @foreach ($khoa->children as $to)
                        <option value="{{ $to->id }}" {{ $donViId == $to->id ? 'selected' : '' }}>&nbsp;&nbsp;└ {{ $to->ten_don_vi }}</option>
                        @endforeach
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-secondary mb-1">Bằng cấp</label>
                    <select name="bangcap_id" class="form-select soft">
                        <option value="">Tất cả bằng cấp</option>
                        @foreach ($bangCaps as $bangCap)
                        <option value="{{ $bangCap->id }}" {{ $bangCapId == $bangCap->id ? 'selected' : '' }}>{{ $bangCap->ten_bang_cap }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col d-flex gap-2">
                    <button type="submit" class="btn btn-hactech">Lọc</button>
                    <a href="{{ route('giangvien.index') }}" class="btn btn-outline-secondary bg-white">Xóa bộ lọc</a>
                </div>
            </div>
        </div>
    </form>
    <p class="text-secondary small">
        Hiển thị <strong>{{ $giangViens->count() }}</strong> / {{ $giangViens->total() }} giảng viên
    </p>

    <div class="table-responsive">
        <table class="table table-gv mb-0">
            <thead>
                <tr>
                    <th>Mã GV</th>
                    <th>Họ và tên</th>
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th>Đơn vị</th>
                    <th>Bằng cấp</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($giangViens as $giangVien)
                <tr>
                    <td class="fw-semibold">{{ $giangVien->ma_gv }}</td>
                    <td>{{ $giangVien->ho_ten }}</td>
                    <td>{{ $giangVien->email }}</td>
                    <td>{{ $giangVien->so_dien_thoai }}</td>
                    <td>{{ $giangVien->donVi->ten_don_vi }}</td>
                    <td>{{ $giangVien->bangCap?->ten_bang_cap ?? 'Chưa cập nhật' }}</td>
                    <td class="text-center text-nowrap">
                        <a href="{{ route('giangvien.show', $giangVien) }}" class="action-icon text-secondary" title="Xem">
                            <i class="bi bi-eye"></i>
                        </a>
                        @can('update', $giangVien)
                        <a href="{{ route('giangvien.edit', $giangVien) }}" class="action-icon text-dark" title="Sửa">
                            <i class="bi bi-pencil"></i>
                        </a>
                        @endcan
                        @can('delete', $giangVien)
                        {{-- Form xóa: gửi POST kèm _method=DELETE; confirm() hỏi lại trước khi gửi --}}
                        <form action="{{ route('giangvien.destroy', $giangVien) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Bạn có chắc chắn muốn xóa giảng viên {{ $giangVien->ho_ten }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-link p-0 action-icon text-danger" title="Xóa">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-secondary py-4">
                        @if ($tuKhoa || $maGv || $donViId || $bangCapId)
                        Không tìm thấy giảng viên nào phù hợp với điều kiện tìm kiếm.
                        @else
                        Chưa có giảng viên nào.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $giangViens->links() }}
    </div>
</div>
@endsection