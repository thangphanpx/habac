@extends('layouts.site')
@section('title', t('Không tìm thấy trang'))
@section('description', t('Đường dẫn không tồn tại.'))

@section('content')
@include('partials.intro', ['title' => t('Không tìm thấy trang'), 'text' => t('Đường dẫn bạn mở không tồn tại hoặc đã được chuyển đi.')])
<section class="section"><div class="wrap"><a class="btn" href="{{ lurl('/') }}">{{ t('Về trang chủ') }} {{ icon() }}</a></div></section>
@endsection
