@extends('layouts.site')
@section('title', 'Dự án tiêu biểu')
@section('description', 'Các công trình xử lý nước thải, khí thải Ngân Hà EC đã bàn giao và đang triển khai, kèm hình ảnh thực tế.')

@section('content')
@include('partials.intro', ['title' => 'Dự án tiêu biểu', 'text' => 'Các công trình Ngân Hà đã bàn giao và đang triển khai, ghi rõ công suất, công nghệ và quy chuẩn đầu ra.'])
<section class="section"><div class="wrap">
<div class="head"><div><p class="eyebrow">Đã bàn giao</p><h2>Công trình đã thực hiện</h2></div><p>Thông tin theo hồ sơ năng lực của công ty.</p></div>
<div class="cards cards-3">
@each('partials.project-card', $done, 'project')
</div>
@include('partials.ongoing')
</div></section>
@if ($photos->isNotEmpty())
<section class="section flush"><div class="wrap">
<div class="head"><div><p class="eyebrow">Thư viện hình ảnh</p><h2>Hình ảnh công trình thực tế</h2></div><p>Hệ thống, thiết bị và hoạt động thi công từ thư viện dự án của Ngân Hà.</p></div>
<div class="filters" hidden role="group" aria-label="Lọc hình ảnh"><button class="filter" data-filter="all" aria-pressed="true">Tất cả</button>@foreach ($categories as $key => $label)<button class="filter" data-filter="{{ $key }}" aria-pressed="false">{{ $label }}</button>@endforeach</div>
<p class="filter-status" role="status">{{ $photos->count() }} hình ảnh · Tất cả</p>
<div class="gallery-grid">
@foreach ($photos as $photo)
<figure class="gallery-item" data-category="{{ $photo->category }}"><a class="gallery-open" href="{{ $photo->image }}" aria-label="Phóng to: {{ $photo->title }}">{{ photo($photo->image, $photo->title) }}</a><figcaption>{{ $photo->title }}<span>{{ $photo->description }}</span></figcaption></figure>
@endforeach
</div>
</div></section>
<dialog class="lightbox" aria-label="Ảnh công trình phóng to"><div class="lightbox-inner"><img class="lightbox-image" alt="" width="1200" height="900"><p class="lightbox-caption" aria-live="polite"></p><div class="lightbox-actions"><button data-prev>Ảnh trước</button><button class="close-dialog" autofocus>Đóng ảnh</button><button data-next>Ảnh tiếp</button></div></div></dialog>
@endif
@endsection
