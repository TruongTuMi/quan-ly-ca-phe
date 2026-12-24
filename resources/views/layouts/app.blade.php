<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('tieude', 'Quản lý quán cà phê')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand navbar-dark bg-dark px-3">
    <a class="navbar-brand" href="/">Quán cà phê</a>
    <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="/ban">Bán hàng</a></li>
        @if ((int) auth()->user()->nd_vaitro === 1)
            <li class="nav-item"><a class="nav-link" href="/mon-uong">Món uống</a></li>
            <li class="nav-item"><a class="nav-link" href="/doanh-thu">Doanh thu</a></li>
        @endif
    </ul>
    <span class="navbar-text me-3">{{ auth()->user()->nd_hoten }}</span>
    <form method="POST" action="/dang-xuat">
        @csrf
        <button class="btn btn-outline-light btn-sm">Đăng xuất</button>
    </form>
</nav>
<main class="container py-4">
    @if (session('thanhcong'))
        <div class="alert alert-success">{{ session('thanhcong') }}</div>
    @endif
    @yield('noidung')
</main>
</body>
</html>