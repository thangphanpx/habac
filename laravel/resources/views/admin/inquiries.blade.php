@extends('layouts.admin')
@section('title', 'Yêu cầu tư vấn')
@section('main-class', $opened && $selected ? 'has-selection' : '')

@section('head')
<x-admin.head title="Yêu cầu tư vấn" lead="Khách gửi từ form liên hệ trên website. Gọi lại cho khách rồi đổi tình trạng để cả văn phòng cùng biết." url="/lien-he" url-label="Xem form liên hệ" />
@endsection

@section('content')
@php
    $statuses = \App\Support\Roles::INQUIRY_STATUS;
    $tabs = [['', 'Tất cả', $counts->sum()]];
    foreach ($statuses as $key => $label) {
        $tabs[] = [$key, $label, $counts[$key] ?? 0];
    }
@endphp
<div class="filters">
<x-admin.tabs label="Lọc theo tình trạng" :$tabs :current="$status" :url="fn ($key) => $link(['status' => $key ?: null, 'page' => null])" />
<form class="search" role="search" action="/admin/inquiries">@if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
<label><span class="sr">Tìm theo tên hoặc số điện thoại</span>{{ icon('search') }}<input type="search" name="q" value="{{ $q }}" maxlength="100" placeholder="Tên hoặc số điện thoại"></label></form>
</div>
@if ($inquiries->isEmpty() && ! $selected)
@if ($q !== '')
<x-admin.empty title="Không tìm thấy yêu cầu nào"><p>Thử gõ một phần tên hoặc vài số cuối.</p><a class="btn quiet" href="/admin/inquiries">Xem tất cả yêu cầu</a></x-admin.empty>
@else
<x-admin.empty :title="$status ? 'Không có yêu cầu nào ở mục này' : 'Chưa có yêu cầu nào'"><p>Yêu cầu khách gửi từ website sẽ hiện ở đây.</p></x-admin.empty>
@endif
@else
<div class="inbox">
<ul class="inbox-list">
@if (! $inquiries->onFirstPage())<li><a href="{{ $link(['page' => $inquiries->currentPage() - 1]) }}"><b>Xem các yêu cầu mới hơn</b></a></li>@endif
@foreach ($inquiries as $inquiry)
<li><a href="{{ $link(['xem' => $inquiry->id]) }}" @class(['is-new' => $inquiry->status === 'new']) @if ($inquiry->is($selected)) aria-current="true" @endif><b>{{ $inquiry->name }}</b><time>{{ $inquiry->sentAt() }}</time><p>{{ $inquiry->topic }}{{ $inquiry->message ? ' · '.\Illuminate\Support\Str::limit($inquiry->message, 160) : '' }}</p>@if ($inquiry->status !== 'done')<span class="tag {{ $inquiry->status }}">{{ $statuses[$inquiry->status] ?? $inquiry->status }}</span>@endif</a></li>
@endforeach
@if ($inquiries->isEmpty())<li class="empty">Không còn yêu cầu nào ở mục này.</li>@endif
@if ($inquiries->hasMorePages())<li><a href="{{ $link(['page' => $inquiries->currentPage() + 1]) }}"><b>Xem các yêu cầu cũ hơn</b></a></li>@endif
</ul>
@if ($selected)
@php($dial = $selected->dial())
<section class="inbox-detail" aria-label="Chi tiết yêu cầu">
<a class="back" href="{{ $link() }}">{{ icon('back') }}<span>Danh sách yêu cầu</span></a>
<div class="person"><div><h2>{{ $selected->name }}</h2><p class="muted">{{ $selected->topic }} · {{ $selected->sentAt('H:i, d/m/Y') }}</p></div>
<x-admin.delete :action="$link([], '/'.$selected->id)" :confirm="'Xóa yêu cầu của '.$selected->name.'?'" text="Số điện thoại, nội dung và ghi chú sẽ mất, không lấy lại được." label="Xóa yêu cầu" /></div>
{{-- Email mã hóa để phần "?bcc=…" khách gõ trong địa chỉ không thành người nhận thêm. --}}
<div class="contact-row"><a class="btn" href="tel:{{ $dial }}">{{ icon('phone') }}Gọi {{ $selected->phone }}</a><a class="btn quiet" href="https://zalo.me/{{ ltrim($dial, '+') }}" target="_blank" rel="noopener noreferrer">{{ icon('chat') }}Nhắn Zalo</a>@if ($selected->email)<a class="btn quiet" href="mailto:{{ str_replace('%40', '@', rawurlencode($selected->email)) }}" title="{{ $selected->email }}">{{ icon('email') }}Gửi email</a>@endif<button class="btn quiet" type="button" data-copy="{{ $dial }}">{{ icon('copy') }}Chép số</button></div>
<p class="message">{{ $selected->message ?: 'Khách không ghi nội dung.' }}</p>
<form class="fields" method="post" action="{{ $link([], '/'.$selected->id) }}" data-guard="{{ $errors->any() ? 'dirty' : '' }}">
@csrf @method('PUT')
<div class="field"><span id="st">Tình trạng</span><div><div class="seg" role="group" aria-labelledby="st">@foreach ($statuses as $key => $label)<button name="status" value="{{ $key }}" aria-pressed="{{ $selected->status === $key ? 'true' : 'false' }}">{{ $label }}</button>@endforeach</div></div></div>
<x-admin.field name="note" label="Ghi chú nội bộ" :value="$selected->note" type="textarea" maxlength="2000" rows="3" placeholder="Ví dụ: đã gọi, hẹn khảo sát sáng thứ Năm" hint="Khách không thấy ghi chú này. Bấm một tình trạng ở trên cũng lưu luôn ghi chú." />
<div class="actions"><button class="btn quiet" name="status" value="{{ $selected->status }}">Lưu ghi chú</button></div>
</form>
</section>
@endif
</div>
@endif
@endsection
