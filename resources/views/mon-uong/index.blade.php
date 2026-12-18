@extends('layouts.app')

@section('tieude', 'Món Uống')

@section('noidung')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Món uống</h1>
        <a href="/mon-uong/them" class="btn btn-primary">Thêm món</a>
    </div>
    <table class="table table-bordered align-middle">
        <thead>
            <tr><th>Mã</th><th>Tên món</th><th>Danh mục</th><th>Giá</th><th>Trạng thái</th></tr>
        </thead>
        <tbody>
            @foreach ($dsMon as $mon)
                <tr>
                    <td>{{ $mon->mon_id }}</td>
                    <td>{{ $mon->mon_ten }}</td>
                    <td>{{ $mon->danhMuc->dm_ten }}</td>
                    <td>{{ number_format($mon->mon_gia, 0, ',', '.') }}đ</td>
                    <td>{{ $mon->mon_trangthai === 1 ? 'Đang bán' : 'Ẩn' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection 