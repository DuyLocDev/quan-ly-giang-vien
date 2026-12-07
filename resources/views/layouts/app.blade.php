<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Tiêu đề trang: lấy từ section title của view con, mặc định là Tổng quan --}}
    <title>@yield('title', 'Tổng quan') - Quản lý giảng viên</title>
    {{-- asset() sinh đường dẫn tới file trong thư mục public --}}
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    @include('partials.header')

    <div class="d-flex">
        @include('partials.sidebar')

        <main class="content">
            @yield('content')

            @include('partials.footer')
        </main>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>