@extends('layouts.admin')
@section('title', 'Yêu cầu tư vấn')

@section('content')
@php($statuses = \App\Support\Roles::INQUIRY_STATUS)
<div class="toolbar">
<h1>Yêu cầu tư vấn</h1>
<form method="get" class="field inline">Lọc
<select name="status" onchange="this.form.submit()">
<option value="">Tất cả ({{ $counts->sum() }})</option>
@foreach ($statuses as $key => $label)<option value="{{ $key }}" @selected($status === $key)>{{ $label }} ({{ $counts[$key] ?? 0 }})</option>@endforeach
</select>
<noscript><button class="btn small">Lọc</button></noscript>
</form>
</div>
@forelse ($inquiries as $inquiry)
<details class="card inquiry">
<summary><span class="badge {{ $inquiry->status }}">{{ $statuses[$inquiry->status] ?? $inquiry->status }}</span><strong>{{ $inquiry->name }}</strong><span>{{ $inquiry->phone }}</span><span class="muted">{{ $inquiry->topic }} · {{ $inquiry->created_at->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y') }}</span></summary>
<div class="inquiry-body">
<p><a href="tel:{{ preg_replace('/[^\d+]/', '', $inquiry->phone) }}">{{ $inquiry->phone }}</a>@if ($inquiry->email) · <a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a>@endif</p>
<p>{{ $inquiry->message ?: '(Không có nội dung)' }}</p>
<form class="form-grid" method="post" action="/admin/inquiries/{{ $inquiry->id }}">
@csrf @method('PUT')
<label class="field">Trạng thái<select name="status">@foreach ($statuses as $key => $label)<option value="{{ $key }}" @selected($inquiry->status === $key)>{{ $label }}</option>@endforeach</select></label>
<label class="field">Ghi chú nội bộ<textarea name="note" maxlength="2000">{{ $inquiry->note }}</textarea></label>
<div class="actions"><button class="btn">Lưu</button></div>
</form>
<form method="post" action="/admin/inquiries/{{ $inquiry->id }}" onsubmit="return confirm('Xóa yêu cầu này?')">@csrf @method('DELETE')<button class="btn danger small">Xóa yêu cầu</button></form>
</div>
</details>
@empty
<p class="muted">Chưa có yêu cầu nào.</p>
@endforelse
@endsection
