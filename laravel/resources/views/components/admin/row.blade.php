{{--
Một mục trong <ul class="rows"> của danh sách nội dung: công tắc hiện/ẩn, Sửa, Xóa, và Lên/Xuống khi sắp xếp.
icon: biểu tượng thay ảnh khi không có ảnh riêng.
cells: chữ của các cột thêm, chỉ hiện trên màn hình rộng (từ 1700px); danh sách đặt --cols-wide và tiêu đề cột class="row-cell" tương ứng.
sortable cần <form id="order" method="post" action="/admin/{type}/order"> (có @csrf, @method('PUT')) trên cùng trang.
--}}
@props(['type', 'id', 'title', 'sub' => '', 'image' => null, 'icon' => null, 'cells' => [], 'meta' => null, 'tab' => '', 'published' => true, 'missing' => false, 'wrap' => false, 'sortable' => true])
@php
    $edit = "/admin/{$type}/{$id}/edit";
    // Nhiều công trình trùng tên hạng mục: hộp xác nhận nêu thêm dòng phụ (chủ đầu tư) để biết đang xóa mục nào.
    $deleteText = ($sub ? \Illuminate\Support\Str::limit($sub, 100)."\n" : '').'Mục này sẽ mất khỏi website và không lấy lại được. Nếu chỉ muốn tạm cất, hãy tắt công tắc “Hiện”.';
@endphp
<li @class(['row', 'is-off' => ! $published]) id="muc-{{ $id }}" data-tab="{{ $tab }}">
<div class="row-main">@if ($sortable)<span class="grip">{{ icon('grip') }}</span>@endif @if ($image)<img class="thumb" src="{{ $image }}" alt="" loading="lazy">@elseif ($icon)<span class="thumb tile">{{ icon($icon) }}</span>@endif<div><a href="{{ $edit }}">{{ $title }}</a>@if ($missing)<span class="tag">Thiếu English</span>@endif @if ($sub)<small @class(['wrap' => $wrap])>{{ $sub }}</small>@endif</div></div>
@foreach ($cells as $cell)
<div class="row-cell">{{ $cell }}</div>
@endforeach
@if ($meta !== null)<div class="row-meta">{{ $meta }}</div>@endif
<form class="toggle" method="post" action="/admin/{{ $type }}/{{ $id }}/published">@csrf @method('PUT')<input type="hidden" name="published" value="{{ $published ? 0 : 1 }}"><button class="switch" role="switch" aria-checked="{{ $published ? 'true' : 'false' }}" aria-label="Hiện trên website: {{ $title }}"><i></i></button></form>
<div class="row-actions"><a class="btn quiet small" href="{{ $edit }}" aria-label="Sửa: {{ $title }}">Sửa</a>
<x-admin.delete action="/admin/{{ $type }}/{{ $id }}" :confirm="'Xóa “'.$title.'”?'" :menu-label="'Thao tác khác: '.$title" :text="$deleteText" /></div>
@if ($sortable)
<div class="row-sort"><input type="hidden" name="ids[]" value="{{ $id }}" form="order"><button class="btn quiet small" form="order" name="move" value="{{ $id }}:up" aria-label="Đưa lên: {{ $title }}">{{ icon('up') }}Lên</button><button class="btn quiet small" form="order" name="move" value="{{ $id }}:down" aria-label="Đưa xuống: {{ $title }}">{{ icon('down') }}Xuống</button></div>
@endif
</li>
