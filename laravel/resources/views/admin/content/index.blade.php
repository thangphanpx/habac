@extends('layouts.admin')
@section('title', $config['title'])

@section('content')
<div class="toolbar">
<h1>{{ $config['title'] }}</h1>
<a class="btn" href="/admin/{{ $type }}/create">+ Thêm mới</a>
</div>
<div class="card"><table>
<thead><tr><th>Ảnh</th><th>Tên</th>@if ($type === 'projects')<th>Nhóm</th>@endif<th>Thứ tự</th><th>Trạng thái</th><th></th></tr></thead>
<tbody>
@forelse ($rows as $row)
<tr>
<td><img class="thumb" src="{{ $row->image }}" alt=""></td>
<td>{{ $row->title }}</td>
@if ($type === 'projects')<td>{{ \App\Support\Roles::PROJECT_CATEGORIES[$row->category] ?? $row->category }}</td>@endif
<td>{{ $row->position }}</td>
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
