@extends('layouts.admin')
@section('title', 'Tổng quan')

@section('head')
<x-admin.head title="Tổng quan" lead="Việc cần làm hôm nay và nội dung mới nhất trên website." url="/" url-label="Mở website" />
@endsection

@section('content')
<div @can('content') class="overview" @endcan>
@can('inquiries')
<section class="block"><div class="block-head"><h2>{{ $newCount ? "{$newCount} yêu cầu mới chưa xử lý" : 'Không có yêu cầu mới' }}</h2><a href="/admin/inquiries{{ $newCount ? '?status=new' : '' }}">Xem tất cả</a></div>
<ul class="lines">
@foreach ($inquiries as $inquiry)
<li><a class="stretch" href="/admin/inquiries?xem={{ $inquiry->id }}"><b>{{ $inquiry->name }}</b><small>{{ $inquiry->topic }} · {{ $inquiry->sentAt() }}</small></a>@if ($inquiry->message)<span class="excerpt">{{ \Illuminate\Support\Str::limit($inquiry->message, 160) }}</span>@endif<a class="btn quiet small" href="tel:{{ $inquiry->dial() }}" aria-label="Gọi {{ $inquiry->name }}, {{ $inquiry->phone }}">{{ icon('phone') }}{{ $inquiry->phone }}</a></li>
@endforeach
</ul></section>
@endcan
@can('content')
<aside><section class="block jobs"><div class="block-head"><h2>Việc hay làm</h2></div><ul>
<li><a href="/admin/pages">{{ icon('window') }}Sửa chữ, số liệu, ảnh trên trang</a></li>
<li><a href="/admin/projects/create">{{ icon('hat') }}Thêm dự án</a></li>
<li><a href="/admin/projects/create?nhom=photo">{{ icon('image') }}Thêm ảnh công trình</a></li>
<li><a href="/admin/posts/create">{{ icon('news') }}Viết tin mới</a></li>
@can('settings')<li><a href="/admin/settings">{{ icon('phone') }}Đổi số điện thoại, địa chỉ</a></li>@endcan
</ul></section>
<section class="block"><div class="block-head"><h2>Nên xem lại</h2></div><ul class="lines">
@foreach ($untranslated as $group)
<li><div><b>{{ $group['text'] }} chưa có bản English</b><small>{{ $group['title'] ?? 'Người xem trang English đang đọc tiếng Việt ở các mục này.' }}</small></div><a href="{{ $group['url'] }}" aria-label="{{ $group['title'] ? 'Bổ sung' : 'Xem' }}: {{ $group['text'] }} chưa có bản English">{{ $group['title'] ? 'Bổ sung' : 'Xem' }}</a></li>
@endforeach
@if ($hidden->isNotEmpty())
<li><div><b>{{ $hidden->sum('count') }} mục đang ẩn khỏi website</b><small>@foreach ($hidden as $group)<a href="{{ $group['url'] }}">{{ $group['text'] }}</a>{{ $loop->last ? '' : ', ' }}@endforeach</small></div></li>
@endif
@if ($untranslated->isEmpty() && $hidden->isEmpty())
<li class="muted">Mọi mục đang hiện trên website và đã có bản English.</li>
@endif
</ul></section></aside>
<div class="latest">
@foreach ($latest as $type => [$title, $items])
@continue($items->isEmpty())
<section class="block"><div class="block-head"><h2>{{ $title }}</h2><a href="/admin/{{ $type }}">Xem tất cả</a></div><ul class="{{ $type === 'projects' ? 'cards' : 'pages' }}">
@foreach ($items as $item)
<li class="row"><div class="row-main">@if ($type === 'projects' && $item->hasPlaceholderImage())<span class="thumb tile">{{ icon('hat') }}</span>@elseif ($item->image)<img class="thumb" src="{{ $item->image }}" alt="" loading="lazy">@endif<div><a href="/admin/{{ $type }}/{{ $item->id }}/edit">{{ $item->title }}</a><small>{{ $item->client ?: $item->excerpt ?: $item->description }}</small></div></div>
<div class="row-meta">{{ $item->created_at->format('d/m/Y') }}</div>
<div class="row-actions"><a class="btn quiet small" href="/admin/{{ $type }}/{{ $item->id }}/edit" aria-label="Sửa: {{ $item->title }}">Sửa</a></div></li>
@endforeach
</ul></section>
@endforeach
</div>
@endcan
</div>
@endsection
