@extends('layouts.site')
@section('title', __('Không tìm thấy trang'))
@section('description', __('Đường dẫn không tồn tại.'))

@section('content')
@include('partials.intro', ['title' => __('Không tìm thấy trang'), 'text' => __('Đường dẫn bạn mở không tồn tại hoặc đã được chuyển đi.')])
<section class="section"><div class="wrap"><a class="btn" href="{{ lurl('/') }}">{{ __('Về trang chủ') }} {{ icon() }}</a></div></section>
@endsection
