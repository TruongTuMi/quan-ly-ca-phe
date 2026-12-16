<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ</title>
</head>
<body>
    <p>Xin chào, {{auth()->user()->nd_hoten}}</p>
    <form method="POST" action="/dang-xuat">
        @csrf
        <button>Đăng xuất</button>
    </form>
</body>
</html>