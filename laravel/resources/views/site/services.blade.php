@extends('layouts.site')
@section('title', 'Dịch vụ')
@section('description', 'Tư vấn hồ sơ môi trường, thiết kế, thi công lắp đặt và vận hành bảo trì hệ thống xử lý môi trường.')

@section('content')
@include('partials.intro', ['title' => 'Dịch vụ', 'text' => 'Tư vấn, thiết kế, thi công và vận hành. Doanh nghiệp có thể chọn từng hạng mục hoặc giao trọn gói.'])
<section class="section"><div class="wrap">
@foreach ($services as $service)
<article class="card row-card">{{ photo($service->image, $service->title) }}<div>@if ($service->subtitle)<small>{{ $service->subtitle }}</small>@endif<h2>{{ $service->title }}</h2><p>{{ $service->intro }}</p><ul class="dots">@foreach ($service->scope as $item)<li>{{ $item }}</li>@endforeach</ul><a class="link" href="/dich-vu/{{ $service->slug }}" aria-label="Tìm hiểu dịch vụ {{ $service->title }}">Tìm hiểu dịch vụ {{ icon() }}</a></div></article>
@endforeach
<div class="supply"><p><b>Cung cấp thiết bị và vật tư.</b> Máy thổi khí, bơm, máy khuấy, thiết bị phân tích môi trường, vật tư điện nước và hóa chất tiêu hao cho hệ thống xử lý.</p><a class="link" href="/thiet-bi">Xem danh mục thiết bị {{ icon() }}</a></div>
</div></section>
@include('partials.process')
@include('partials.faq')
@endsection
