@extends('layouts.admin')
@section('title', 'Danh sách trên trang')

@section('head')
<x-admin.head title="Danh sách trên trang" lead="Các mục lặp lại trên website như số liệu, quy trình, câu hỏi thường gặp. Chọn danh sách để thêm, sửa, ẩn hoặc đổi thứ tự." />
@endsection

@section('content')
<div class="panel pages">
<div class="list-head" aria-hidden="true"><span>Danh sách</span><span>Số mục</span><span></span></div>
<ul>
@foreach ($lists as $type => $list)
<li class="row"><div class="row-main"><div><a href="/admin/{{ $type }}">{{ $list['title'] }}</a><small class="wrap">{{ $list['note'] }}</small></div></div>
<div class="row-meta">{{ $counts[$type] ?? 0 }} mục</div>
<div class="row-actions"><a class="btn quiet small" href="/admin/{{ $type }}" aria-label="Mở: {{ $list['title'] }}">Mở</a></div></li>
@endforeach
</ul></div>
@endsection
