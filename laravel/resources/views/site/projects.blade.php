@extends('layouts.site')
@section('title', t('Dự án tiêu biểu'))
@section('description', t('Các công trình xử lý nước thải, khí thải Ngân Hà EC đã bàn giao và đang triển khai, kèm hình ảnh thực tế.'))

@section('content')
@include('partials.intro', ['title' => t('Dự án tiêu biểu'), 'text' => t('Các công trình Ngân Hà đã bàn giao và đang triển khai, ghi rõ công suất, công nghệ và quy chuẩn đầu ra.')])
<section class="section"><div class="wrap">
@if ($done->isNotEmpty())
<div class="head"><div><p class="eyebrow">{{ t('Đã bàn giao') }}</p><h2>{{ t('Công trình đã thực hiện') }}</h2></div><p>{{ t('Thông tin theo hồ sơ năng lực của công ty.') }}</p></div>
<div class="cards cards-3">
@each('partials.project-card', $done, 'project')
</div>
@endif
@include('partials.ongoing')
</div></section>
@if ($photos->isNotEmpty())
<section class="section flush"><div class="wrap">
<div class="head"><div><p class="eyebrow">{{ t('Thư viện hình ảnh') }}</p><h2>{{ t('Hình ảnh công trình thực tế') }}</h2></div><p>{{ t('Hệ thống, thiết bị và hoạt động thi công từ thư viện dự án của Ngân Hà.') }}</p></div>
@if (categories('photo-groups')->isNotEmpty())
<div class="filters" hidden role="group" aria-label="{{ __('Lọc hình ảnh') }}"><button class="filter" data-filter="all" aria-pressed="true">{{ __('Tất cả') }}</button>@foreach (categories('photo-groups') as $key => $group)<button class="filter" data-filter="{{ $key }}" aria-pressed="false">{{ $group->tr('title') }}</button>@endforeach</div>
@endif
<p class="filter-status" role="status" data-unit="{{ __('hình ảnh') }}">{{ $photos->count() }} {{ __('hình ảnh') }} · {{ __('Tất cả') }}</p>
<div class="gallery-grid">
@foreach ($photos as $photo)
<figure class="gallery-item" data-category="{{ $photo->category }}"><a class="gallery-open" href="{{ $photo->image }}" aria-label="{{ __('Phóng to') }}: {{ $photo->tr('title') }}">{{ photo($photo->image, $photo->tr('title')) }}</a><figcaption>{{ $photo->tr('title') }}<span>{{ $photo->tr('description') }}</span></figcaption></figure>
@endforeach
</div>
</div></section>
<dialog class="lightbox" aria-label="{{ __('Ảnh công trình phóng to') }}"><div class="lightbox-inner"><img class="lightbox-image" alt="" width="1200" height="900"><p class="lightbox-caption" aria-live="polite"></p><div class="lightbox-actions"><button data-prev>{{ __('Ảnh trước') }}</button><button class="close-dialog" autofocus>{{ __('Đóng ảnh') }}</button><button data-next>{{ __('Ảnh tiếp') }}</button></div></div></dialog>
@endif
@endsection
