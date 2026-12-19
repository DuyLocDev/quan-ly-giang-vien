<header class="topbar">
    <a href="{{ route('home') }}" class="logo">
        <img src="{{ asset('images/logo-hactech.png') }}" alt="HACTECH">
    </a>
    <div class="d-flex align-items-center gap-3">
        <span class="system-name">Hệ thống quản lý giảng viên</span>
        {{-- Nút đăng xuất phải là form POST kèm @csrf --}}
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-box-arrow-right"></i> Đăng xuất
            </button>
        </form>
        <span class="fw-semibold">
            <i class="bi bi-person"></i> {{ auth()->user()->name }}
            <span class="badge text-bg-light border">{{ auth()->user()->vaiTro->ten_vai_tro }}</span>
        </span>
    </div>
</header>