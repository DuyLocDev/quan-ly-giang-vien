<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Quản lý giảng viên</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    <div class="auth-page">
        <div class="auth-card">
            <div class="text-center mb-3">
                <img src="{{ asset('images/logo-hactech.png') }}" alt="HACTECH" class="logo">
            </div>

            @if (session('success'))
            <div class="alert alert-success py-2">{{ session('success') }}</div>
            @endif

            @yield('content')
        </div>
    </div>
</body>

</html>