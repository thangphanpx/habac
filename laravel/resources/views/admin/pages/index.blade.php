@extends('layouts.admin')
@section('title', 'Chữ và ảnh trên trang')

@section('head')
<x-admin.head title="Chữ và ảnh trên trang" lead="Chọn trang có chỗ cần sửa, rồi bấm thẳng vào câu hoặc ảnh đó. Lưu xong website đổi ngay." url="/" />
@endsection

@section('content')
<div class="split">
@foreach ([['Các trang', '', array_diff_key($pages, \App\Support\PageTexts::PARTS)], ['Phần xuất hiện ở nhiều trang', 'Sửa một lần, mọi trang đều đổi', array_intersect_key($pages, \App\Support\PageTexts::PARTS)]] as [$heading, $note, $group])
<section class="block pages"><div class="block-head"><h2>{{ $heading }}</h2>@if ($note)<span class="small muted">{{ $note }}</span>@endif</div>
<ul>
@foreach ($group as $page => $config)
@php($changes = count(array_intersect_key($config['items'], $edited)))
<li class="row"><div class="row-main"><div><a href="/admin/pages/{{ $page }}">{{ $config['label'] }}</a>
@if ($config['lists'])<div class="page-lists"><span>Danh sách:</span>@foreach ($config['lists'] as $list)<a href="/admin/{{ $list }}">{{ $lists[$list] }}</a>@endforeach</div>@endif
</div></div><div class="row-meta">@if ($changes){{ $changes }} chỗ đã sửa @endif</div>
<div class="row-actions"><a class="btn quiet small" href="/admin/pages/{{ $page }}" aria-label="Sửa: {{ $config['label'] }}">Sửa</a></div></li>
@endforeach
</ul></section>
@endforeach
</div>
@endsection
