@extends('layouts.app')

@section('tieude', 'Doanh thu')

@section('noidung')
    <h1 class="h4 mb-3">Doanh thu theo ngày</h1>

    <form method="GET" action="/doanh-thu" class="row g-2 mb-3">
        <div class="col-auto">
            <input type="date" name="ngay" value="{{ $ngay }}" class="form-control">
        </div>
        <div class="col-auto">
            <button class="btn btn-primary">Xem</button>
        </div>
    </form>

    <p class="h5">
        Số hóa đơn: {{ $dsHoaDon->count() }} -
        Tổng doanh thu: {{ number_format($tongDoanhThu, 0, ',', '.') }}đ
    </p>

    <table class="table table-bordered">
        <thead>
            <tr><th>Hóa đơn</th><th>Bàn</th><th>Người lập</th><th>Giờ thanh toán</th><th>Tổng tiền</th></tr>
        </thead>
        <tbody>
            @forelse ($dsHoaDon as $hd)
                <tr>
                    <td><a href="/hoa-don/{{ $hd->hd_id }}">#{{ $hd->hd_id }}</a></td>
                    <td>{{ $hd->ban->ban_ten }}</td>
                    <td>{{ $hd->nguoiDung->nd_hoten }}</td>
                    <td>{{ $hd->hd_ngaythanhtoan->format('H:i') }}</td>
                    <td>{{ number_format($hd->hd_tongtien, 0, ',', '.') }}đ</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Chưa có hóa đơn nào trong ngày này.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
