@extends('layouts.site')
@section('title', $service->title)
@section('description', $service->intro)

@section('content')
@include('partials.intro', ['title' => $service->title, 'text' => $service->intro, 'parent' => ['/dich-vu', 'Dịch vụ']])
<section class="section"><div class="wrap content-split"><div class="prose">
<h2>Phương án theo công trình</h2>
<p>{{ $service->description }}</p>
<h2>Phạm vi triển khai</h2>
<ul class="scope-list">@foreach ($service->scope as $item)<li data-reveal>{{ $item }}</li>@endforeach</ul>
<h2>Thông tin để bắt đầu</h2>
<p>Hãy chia sẻ loại hình dự án, vị trí công trình, nhu cầu hiện tại và các tài liệu bạn đã có. Đội ngũ Ngân Hà sẽ trao đổi để làm rõ yêu cầu trước khi đề xuất phương án.</p>
<a class="btn" href="/lien-he?{{ http_build_query(['dich-vu' => $service->title]) }}">Liên hệ tư vấn {{ icon() }}</a>
</div><figure class="service-detail-image" data-reveal>{{ photo($service->image, $service->title) }}<figcaption>Hình ảnh trong thư viện Ngân Hà.</figcaption></figure></div></section>
@include('partials.process')
@endsection
