@extends('layouts.site')
@section('title', 'Không tìm thấy trang')
@section('description', 'Đường dẫn không tồn tại.')

@section('content')
@include('partials.intro', ['title' => 'Không tìm thấy trang', 'text' => 'Đường dẫn bạn mở không tồn tại hoặc đã được chuyển đi.'])
<section class="section"><div class="wrap"><a class="btn" href="/">Về trang chủ {{ icon() }}</a></div></section>
@endsection
