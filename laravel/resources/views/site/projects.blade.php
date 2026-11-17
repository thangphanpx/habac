@extends('layouts.site')
@section('title', 'Thư viện công trình')
@section('description', 'Hình ảnh công trình, hệ thống và thiết bị thực tế từ thư viện Ngân Hà.')

@section('content')
@include('partials.intro', ['title' => 'Thư viện công trình', 'text' => 'Hình ảnh hệ thống, thiết bị và hoạt động thi công từ thư viện dự án Ngân Hà.'])
<section class="section"><div class="wrap">
<div class="filters" hidden role="group" aria-label="Lọc hình ảnh"><button class="filter" data-filter="all" aria-pressed="true">Tất cả</button>@foreach ($categories as $key => $label)<button class="filter" data-filter="{{ $key }}" aria-pressed="false">{{ $label }}</button>@endforeach</div>
<p class="filter-status" role="status">{{ $projects->count() }} hình ảnh · Tất cả</p>
<div class="gallery-grid">
@foreach ($projects as $project)
<figure class="gallery-item" data-category="{{ $project->category }}" data-reveal><a class="gallery-open" href="{{ $project->image }}" aria-label="Phóng to: {{ $project->title }}">{{ photo($project->image, $project->title) }}</a><figcaption>{{ $project->title }}<span>{{ $project->description }}</span></figcaption></figure>
@endforeach
</div>
</div></section>
<dialog class="lightbox" aria-label="Ảnh công trình phóng to"><div class="lightbox-inner"><img class="lightbox-image" alt="" width="1200" height="900"><p class="lightbox-caption" aria-live="polite"></p><div class="lightbox-actions"><button data-prev>Ảnh trước</button><button class="close-dialog" autofocus>Đóng ảnh</button><button data-next>Ảnh tiếp</button></div></div></dialog>
@endsection
