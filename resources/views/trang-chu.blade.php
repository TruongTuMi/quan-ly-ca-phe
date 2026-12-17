@extends('layouts.app')

@section('noidung')
    <h1 class="h4">Xin chào, {{ auth()->user()->nd_hoten }}</h1>
@endsection
