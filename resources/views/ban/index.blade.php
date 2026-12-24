@extends('layouts.app')

@section('tieude', 'Bán hàng')

@section('noidung')
    <h1 class="h4 mb-3">Sơ đồ bàn</h1>
    
    <div class="row g-3">
        @foreach ($dsBan as $ban)
            <div class="col-6 col-md-4">
                <form method="POST" action="/ban/{{ $ban->ban_id }}/mo">
                    @csrf
                    <button class="btn w-100 py-4 {{ $ban->ban_trangthai === 1 ? 'btn-warning' : 'btn-outline-success'}}">
                        <strong>{{ $ban->ban_ten }}</strong><br>
                        {{ $ban->ban_trangthai === 1 ? 'có khách' : 'Trống' }}
                    </button>
                </form>
            </div>
        @endforeach
    </div>
@endsection