@extends('layouts.site')
@section('title', 'Liên hệ báo giá')
@section('description', 'Liên hệ Ngân Hà EC qua hotline, Zalo, email hoặc gửi biểu mẫu yêu cầu báo giá.')

@section('content')
@include('partials.intro', ['title' => 'Liên hệ báo giá', 'text' => 'Gọi hotline, nhắn Zalo, gửi email hoặc điền biểu mẫu. Ngân Hà sẽ liên hệ lại để làm rõ yêu cầu.'])
<section class="section">@include('partials.contact')</section>
@endsection
