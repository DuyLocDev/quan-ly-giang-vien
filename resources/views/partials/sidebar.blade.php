<aside class="sidebar">
    <nav class="nav flex-column">
        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
            <i class="bi bi-house"></i> Tổng quan
        </a>
        <a class="nav-link {{ request()->routeIs('giangvien.*') ? 'active' : '' }}" href="{{ route('giangvien.index') }}">
            <i class="bi bi-people"></i> Quản lý giảng viên
        </a>
        {{-- Mục Hồ sơ của tôi: chỉ hiện khi tài khoản đã gắn với một giảng viên --}}
        @if (auth()->user()->giangvien_id)
        <a class="nav-link" href="{{ route('giangvien.show', auth()->user()->giangvien_id) }}">
            <i class="bi bi-person-vcard"></i> Hồ sơ của tôi
        </a>
        @endif

        {{-- Nhóm Danh mục chỉ hiện với tài khoản có quyền quan-tri (admin) --}}
        @can('quan-tri')
        <div class="menu-title"><i class="bi bi-diagram-3"></i> Danh mục</div>
        <a class="nav-link {{ request()->routeIs('bangcap.*') ? 'active' : '' }}" href="{{ route('bangcap.index') }}">
            <i class="bi bi-mortarboard"></i> Bằng cấp
        </a>
        @endcan

        <div class="menu-title"><i class="bi bi-gear"></i> Hệ thống</div>
        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
            <i class="bi bi-info-circle"></i> Giới thiệu
        </a>
    </nav>
</aside>