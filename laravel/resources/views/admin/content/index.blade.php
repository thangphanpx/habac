@extends('layouts.admin')
@section('title', $config['title'])

@section('content')
<div class="toolbar">
<h1>{{ $config['title'] }}</h1>
<a class="btn" href="/admin/{{ $type }}/create">+ Thêm mới</a>
</div>
<div class="card"><table>
@php($fields = $config['fields'])
<thead><tr>@isset($fields['image'])<th>Ảnh</th>@endisset<th>Tên</th>@isset($fields['category'])<th>{{ $fields['category']['label'] }}</th>@endisset @isset($fields['position'])<th>Thứ tự</th>@endisset<th>Trạng thái</th><th></th></tr></thead>
<tbody>
@forelse ($rows as $row)
<tr>
@isset($fields['image'])<td><img class="thumb" src="{{ $row->image }}" alt=""></td>@endisset
<td>{{ $row->title }}@if ($row->client)<br><small class="muted">{{ $row->client }}</small>@endif</td>
@isset($fields['category'])<td>{{ $fields['category']['options'][$row->category] ?? $row->category }}</td>@endisset
@isset($fields['position'])<td>{{ $row->position }}</td>@endisset
<td>@if ($row->published)<span class="badge">Hiển thị</span>@else<span class="badge off">Ẩn</span>@endif</td>
<td><div class="actions">
<a class="btn secondary small" href="/admin/{{ $type }}/{{ $row->id }}/edit">Sửa</a>
<form method="post" action="/admin/{{ $type }}/{{ $row->id }}" onsubmit="return confirm('Xóa mục này? Thao tác không thể hoàn tác.')">@csrf @method('DELETE')<button class="btn danger small">Xóa</button></form>
</div></td>
</tr>
@empty
<tr><td colspan="6" class="muted">Chưa có dữ liệu.</td></tr>
@endforelse
</tbody>
</table></div>
@endsection
