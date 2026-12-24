@extends('layouts.site')
@section('title', t('Dịch vụ'))
@section('description', t('Tư vấn hồ sơ môi trường, thiết kế, thi công lắp đặt và vận hành bảo trì hệ thống xử lý môi trường.'))

@section('content')
@include('partials.intro', ['title' => t('Dịch vụ'), 'text' => t('Tư vấn, thiết kế, thi công và vận hành. Doanh nghiệp có thể chọn từng hạng mục hoặc giao trọn gói.')])
<section class="section"><div class="wrap">
@foreach ($services as $service)
<article class="card row-card">{{ photo($service->image, $service->tr('title')) }}<div>@if ($service->subtitle)<small>{{ $service->tr('subtitle') }}</small>@endif<h2>{{ $service->tr('title') }}</h2><p>{{ $service->tr('intro') }}</p><ul class="dots">@foreach ($service->tr('scope') as $item)<li>{{ $item }}</li>@endforeach</ul><a class="link" href="{{ lurl('/dich-vu/'.$service->slug) }}" aria-label="{{ __('Tìm hiểu dịch vụ :name', ['name' => $service->tr('title')]) }}">{{ t('Tìm hiểu dịch vụ') }} {{ icon() }}</a></div></article>
@endforeach
<div class="supply"><p><b>{{ t('Cung cấp thiết bị và vật tư.') }}</b> {{ t('Máy thổi khí, bơm, máy khuấy, thiết bị phân tích môi trường, vật tư điện nước và hóa chất tiêu hao cho hệ thống xử lý.') }}</p><a class="link" href="{{ lurl('/thiet-bi') }}">{{ t('Xem danh mục thiết bị') }} {{ icon() }}</a></div>
</div></section>
@include('partials.process')
@include('partials.faq')
@endsection
