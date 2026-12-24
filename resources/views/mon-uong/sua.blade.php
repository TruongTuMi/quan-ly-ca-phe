@extends('layouts.app')

@section('tieude', 'Sửa món')

@section('noidung')
    <h1 class="h4 mb-3">Sửa món</h1>

    <form method="POST" action="/mon-uong/{{ $mon->mon_id }}" style="max-width: 500px">
        @csrf

        <div class="mb-3">
            <label class="form-label" for="dm_id">Danh mục</label>
            <select class="form-select @error('dm_id') is-invalid @enderror" id="dm_id" name="dm_id">
                <option value="">-- Chọn danh mục --</option>
                @foreach ($dsDanhMuc as $dm)
                    <option value="{{ $dm->dm_id }}" @selected(old('dm_id', $mon->dm_id) == $dm->dm_id)>{{ $dm->dm_ten }}</option>
                @endforeach
            </select>
            @error('dm_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="mon_ten">Tên món</label>
            <input class="form-control @error('mon_ten') is-invalid @enderror"
                id="mon_ten" name="mon_ten" value="{{ old('mon_ten', $mon->mon_ten) }}">
            @error('mon_ten')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="mon_gia">Giá (đồng)</label>
            <input type="number" min="0" class="form-control @error('mon_gia') is-invalid @enderror"
                id="mon_gia" name="mon_gia" value="{{ old('mon_gia', $mon->mon_gia) }}">
            @error('mon_gia')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn btn-primary">Lưu</button>
        <a href="/mon-uong" class="btn btn-outline-secondary">Hủy</a>
    </form>
@endsection 