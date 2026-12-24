@extends('layouts.admin', ['full' => true])
@section('title', 'Sửa '.$label)
@push('scripts')
<script src="{{ versioned_asset('page-editor.js') }}" defer></script>
@endpush

@section('content')
@php
    $addresses = fn (array $preview) => ['vi' => $preview['path'].'?xem-thu=1', 'en' => rtrim('/en'.$preview['path'], '/').'?xem-thu=1'];
    $first = $addresses(reset($previews));
    $outdated = array_intersect_key(session('outdated', []), $visible->all() + $hidden->all());
@endphp
<form class="editor" method="post" action="/admin/pages/{{ $page }}" enctype="multipart/form-data" data-lang="" data-guard="{{ $errors->any() ? 'dirty' : '' }}">
@csrf @method('PUT')
<header class="ed-bar"><a class="back" href="/admin/pages" aria-label="Về danh sách trang">{{ icon('back') }}<span>Các trang</span></a><h1>{{ $label }}</h1><span class="save-state" role="status"></span>
<x-admin.languages en="English" />
<button type="button" class="btn quiet" data-discard hidden>Bỏ thay đổi</button><button class="btn">Lưu</button></header>
<div class="ed-panel"><div class="ed-find"><label class="search"><span class="sr">Tìm câu</span>{{ icon('search') }}<input type="search" data-find-phrase placeholder="Tìm câu trên trang"></label></div>
<p class="ed-note" role="status" hidden></p>
@if ($outdated)
<div class="ed-note" data-outdated role="status"><strong>Bạn mới sửa một ngôn ngữ. Hãy sửa nốt bản còn lại để hai trang nói cùng một ý:</strong>
<ul>@foreach ($outdated as $hash => $language)<li>Bản {{ $language }} của <a href="#cau-{{ $hash }}" data-to="{{ $language === 'English' ? 'en' : 'vi' }}">{{ \Illuminate\Support\Str::limit(($visible[$hash] ?? $hidden[$hash])['key'], 80) }}</a></li>@endforeach</ul>
<button type="button" class="link-btn" data-close="[data-outdated]">Đã xem</button></div>
@endif
<div class="phrases">
@foreach ($visible as $hash => $item)
@include('admin.pages.phrase')
@endforeach
@if ($hidden->isNotEmpty())
<details class="advanced hidden-phrases"><summary>Không nhìn thấy trên trang ({{ $hidden->count() }})</summary><div>
@foreach ($hidden as $hash => $item)
@include('admin.pages.phrase')
@endforeach
</div></details>
@endif
<p class="empty" data-none hidden>Không có câu nào như vậy ở trang này.</p>
</div></div>
<section class="ed-stage" aria-label="Trang xem thử" hidden><div class="ed-tools"><p>Bấm vào câu hoặc ảnh cần sửa</p>
@if (count($previews) > 1)
<select data-preview aria-label="Trang đang xem thử">
@foreach ($previews as $name => $preview)
<option data-vi="{{ $addresses($preview)['vi'] }}" data-en="{{ $addresses($preview)['en'] }}" data-source="{{ json_encode((object) $preview['source']) }}">{{ $name }}</option>
@endforeach
</select>
@endif
<div class="seg" role="group" aria-label="Cỡ màn hình xem thử"><button type="button" data-size="desk" aria-pressed="true">Máy tính</button><button type="button" data-size="phone" aria-pressed="false">Điện thoại</button></div></div>
{{-- sandbox: trang xem thử không gửi được form, không mở thẻ mới, không chuyển trang quản trị đi nơi khác. --}}
<div class="ed-view"><iframe title="{{ $label }} trên website" sandbox="allow-same-origin allow-scripts" data-vi="{{ $first['vi'] }}" data-en="{{ $first['en'] }}"></iframe></div></section>
<div class="ed-switch" role="group" aria-label="Kiểu xem"><button type="button" data-show="page" aria-pressed="true">Xem trang</button><button type="button" data-show="list" aria-pressed="false">Danh sách câu</button></div>
</form>
<script type="application/json" id="sources">@json($sources)</script>
@endsection
