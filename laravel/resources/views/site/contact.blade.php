@extends('layouts.site')
@section('title', t('Liên hệ báo giá'))
@section('description', t('Liên hệ Ngân Hà EC qua hotline, Zalo, email hoặc gửi biểu mẫu yêu cầu báo giá.'))

@section('content')
@include('partials.intro', ['title' => t('Liên hệ báo giá'), 'text' => t('Gọi hotline, nhắn Zalo, gửi email hoặc điền biểu mẫu. Ngân Hà sẽ liên hệ lại để làm rõ yêu cầu.')])
<section class="section">@include('partials.contact')</section>
@endsection
