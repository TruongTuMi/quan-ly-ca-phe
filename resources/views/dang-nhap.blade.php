<!DOCTYPE html>
<html lang='vi'>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng Nhập</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container" style="max-width: 400px; margin-top: 12vh;">
    <h1 class="h4 mb-3 text-center">Quản lý quán cà phê</h1>
    <form method="POST" action="/dang-nhap" class="card card-body shadow-sm">
        @csrf
        @error('nd_tendangnhap')
            <div class="alert alert-danger">{{$message}}</div>
        @enderror
        <div class="mb-3">
            <label class="form-label" for="nd_tendangnhap">Tên đăng nhập</label>
            <input class="form-control" id="nd_tendangnhap" name="nd_tendangnhap" value="{{ old('nd_tendangnhap') }}" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Mật khẩu</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <button class="btn btn-primary w-100">Đăng nhập</button>
    </form>
</div>
</body>
</html>