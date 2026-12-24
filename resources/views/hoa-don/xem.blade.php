@extends('layouts.app')

@section('tieude', 'Hóa đơn')

@section('noidung')
    <h1 class="h4 mb-3">Hóa đơn #{{ $hoaDon->hd_id }} - {{ $hoaDon->ban->ban_ten }}</h1>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    @if ($hoaDon->hd_trangthai === 0)
        <form method="POST" action="/hoa-don/{{ $hoaDon->hd_id }}/them-mon" class="row g-2 mb-3">
            @csrf
            <div class="col-md-4">
                <select name="mon_id" class="form-select">
                    @foreach ($dsMon as $mon)
                        <option value="{{ $mon->mon_id }}">{{ $mon->mon_ten }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="cthd_soluong" value="1" min="1" class="form-control">
            </div>
            <div class="col-md-4">
                <input name="cthd_ghichu" class="form-control" placeholder="Ghi chú">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Thêm</button>
            </div>
        </form>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr><th>Món</th><th>Số lượng</th><th>Đơn giá</th><th>Thành tiền</th><th>Ghi chú</th></tr>
        </thead>
        <tbody>
            @foreach ($hoaDon->chiTietHoaDon as $ct)
                <tr>
                    <td>{{ $ct->monUong->mon_ten }}</td>
                    <td>{{ $ct->cthd_soluong }}</td>
                    <td>{{ number_format($ct->cthd_dongia, 0, ',', '.') }}đ</td>
                    <td>{{ number_format($ct->cthd_soluong * $ct->cthd_dongia, 0, ',', '.') }}đ</td>
                    <td>{{ $ct->cthd_ghichu }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="h5">Tổng tiền: {{ number_format($hoaDon->hd_tongtien, 0, ',', '.') }}đ</p>

    @if ($hoaDon->hd_trangthai === 0)
        <form method="POST" action="/hoa-don/{{ $hoaDon->hd_id }}/thanh-toan">
            @csrf
            <button class="btn btn-success">Thanh toán</button>
        </form>
    @else
        <div class="alert alert-success">Đã thanh toán</div>
    @endif

    <a href="/ban" class="btn btn-link px-6">Quay lại sơ đồ bàn</a>
@endsection