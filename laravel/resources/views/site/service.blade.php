@extends('layouts.site')
@section('title', $service->title)
@section('description', $service->intro)

@section('content')
@include('partials.intro', ['title' => $service->title, 'text' => $service->intro, 'parent' => ['/dich-vu', 'Dịch vụ']])
<section class="section"><div class="wrap split"><div class="prose">
<h2>Cách Ngân Hà thực hiện</h2>
<p>{{ $service->description }}</p>
<h2>Phạm vi công việc</h2>
<ul>@foreach ($service->scope as $item)<li>{{ $item }}</li>@endforeach</ul>
<h2>Thông tin để bắt đầu</h2>
<p>Hãy chia sẻ loại hình dự án, vị trí công trình, nhu cầu hiện tại và các tài liệu bạn đã có. Đội ngũ Ngân Hà sẽ trao đổi để làm rõ yêu cầu trước khi đề xuất phương án.</p>
<a class="btn btn-primary" href="/lien-he">Yêu cầu báo giá {{ icon() }}</a>
</div><figure>{{ photo($service->image, $service->title) }}<figcaption>Hình ảnh trong thư viện Ngân Hà.</figcaption></figure></div></section>
@include('partials.process')
@endsection
