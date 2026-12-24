@extends('layouts.admin')
@section('title', $config['title'])
@php
    $sortable = isset($config['fields']['position']) && $rows->count() > 1;
    $search = $tabs || $rows->count() > 10;
    $create = "/admin/{$type}/create";
    // Cột thêm trên màn hình rộng; bề rộng cột ở .list-projects, .list-posts trong admin.css.
    $columns = ['projects' => ['Công suất', 'Công nghệ'], 'posts' => ['Tóm tắt']][$type] ?? [];
@endphp

@section('head')
<x-admin.head :title="$config['title']" :back="isset($config['list']) ? '/admin/lists' : null" back-label="Danh sách trên trang" :url="$config['url']">
<x-slot:lead>
@if ($type === 'projects')
<span data-tab-note="">{{ $config['note'] }}</span><span data-tab-note="done" hidden>3 công trình đầu tiên đang hiện được đưa ra Trang chủ. Bấm Sắp xếp để đổi.</span><span data-tab-note="ongoing" hidden>Hiện thành danh sách tên và chủ đầu tư, không có ảnh.</span><span data-tab-note="photo" hidden>Ảnh trong thư viện ở trang Dự án. <a href="/admin/photo-groups">Thêm hoặc sửa tên nhóm ảnh</a>.</span>
@else
{{ $config['note'] }}
@endif
</x-slot:lead>
@if ($sortable)<a class="btn quiet sort-open" href="?sap-xep=1" data-sort="on">{{ icon('sort') }}Sắp xếp</a>@endif
<a class="btn" href="{{ $create }}" data-add="{{ $create }}">{{ icon('plus') }}Thêm mới</a>
</x-admin.head>
@endsection

@section('content')
@if ($rows->isEmpty())
<x-admin.empty :title="'Chưa có '.($config['one'] ?? 'mục').' nào'"><p>{{ $config['note'] }}</p><a class="btn quiet" href="{{ $create }}">{{ icon('plus') }}Thêm {{ $config['one'] ?? 'mục' }} đầu tiên</a></x-admin.empty>
@else
@if ($search)
<div class="filters js-only" hidden>
@if ($tabs)<x-admin.tabs label="Lọc theo nhóm" :tabs="[['', 'Tất cả', $rows->count()], ...$tabs]" />@endif
<label class="search"><span class="sr">Tìm trong danh sách</span>{{ icon('search') }}<input type="search" data-find placeholder="Tìm trong danh sách"></label></div>
@endif
<section @class(['list', "list-{$type}", 'no-group' => ! $groups, 'no-thumb' => ! isset($config['fields']['image']), 'is-sorting' => $sortable && request()->boolean('sap-xep')])>
@if ($sortable)
<form id="order" method="post" action="/admin/{{ $type }}/order">@csrf @method('PUT')</form>
<div class="sort-bar"><p>Kéo thả hoặc bấm Lên, Xuống. Thứ tự được lưu ngay. <b data-order-state role="status"></b></p><a class="btn small" href="/admin/{{ $type }}" data-sort="off">Xong</a></div>
@endif
<div class="list-head" aria-hidden="true"><span><span>Tên</span>@if (! $groups)<span class="sub">Nội dung</span>@endif</span>@foreach ($columns as $column)<span class="row-cell">{{ $column }}</span>@endforeach @if ($groups)<span>{{ $config['fields']['category']['label'] }}</span>@endif<span>Trên website</span><span></span></div>
<ul class="rows">
@foreach ($rows as $row)
@php
    $sub = match ($type) {
        'projects' => $row->client ?: $row->description,
        'posts' => 'Ngày đăng '.$row->created_at->format('d/m/Y'),
        'services' => $row->intro,
        'products' => $row->use_text,
        'technologies' => $row->summary,
        'fields' => implode(' · ', $row->lines ?? []),
        default => $row->text,
    };
    $placeholder = $type === 'projects' && $row->hasPlaceholderImage();
@endphp
<x-admin.row :$type :id="$row->id" :title="$type === 'stats' ? trim($row->title.' '.$row->subtitle) : $row->title" :sub="\Illuminate\Support\Str::limit($sub ?? '', 160)" :image="$placeholder ? null : $row->image" :icon="$placeholder ? 'hat' : null" :cells="match ($type) { 'projects' => [$row->capacity, $row->technology], 'posts' => [$row->excerpt], default => [] }" :meta="$groups ? $config['tabs'][$row->category] ?? $groups[$row->category] ?? 'Chưa có nhóm' : null" :tab="$tab($row)" :published="$row->published" :missing="(bool) $row->missingEnglish()" :wrap="isset($config['list'])" :$sortable />
@endforeach
</ul>
<x-admin.empty title="Không tìm thấy mục nào" data-none hidden><p>Thử gõ ít chữ hơn{{ $tabs ? ' hoặc chọn thẻ “Tất cả”' : '' }}.</p></x-admin.empty>
</section>
@endif
@endsection
