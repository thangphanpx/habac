@extends('layouts.site')
@section('title', 'Giải pháp & dịch vụ')
@section('description', 'Thiết kế và thi công xử lý nước thải sinh hoạt, công nghiệp; tư vấn hồ sơ môi trường.')

@section('content')
@include('partials.intro', ['title' => 'Giải pháp & dịch vụ', 'text' => 'Từ đặc tính nguồn thải đến phương án công nghệ. Ngân Hà hỗ trợ doanh nghiệp trong từng giai đoạn triển khai.'])
<section class="section"><div class="wrap">
@foreach ($services as $service)
<article class="service-row">{{ photo($service->image, $service->title) }}<div data-reveal><h3>{{ $service->title }}</h3></div><div data-reveal data-delay="70"><p>{{ $service->intro }}</p><a class="text-link" href="/dich-vu/{{ $service->slug }}">Tìm hiểu dịch vụ {{ icon() }}</a></div></article>
@endforeach
</div></section>
@include('partials.process')
@include('partials.faq')
@endsection
