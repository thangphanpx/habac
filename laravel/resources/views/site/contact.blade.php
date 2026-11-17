@extends('layouts.site')
@section('title', 'Liên hệ tư vấn')
@section('description', 'Liên hệ Ngân Hà EC để được tư vấn giải pháp xử lý nước và môi trường.')

@php($phone = phone_digits($site['phone']))
@section('content')
@include('partials.intro', ['title' => 'Bắt đầu từ một trao đổi', 'text' => 'Chia sẻ nhu cầu của bạn. Ngân Hà sẽ cùng bạn làm rõ yêu cầu kỹ thuật và hướng triển khai phù hợp.'])
<section class="section"><div class="wrap contact-layout">
<div><h2>Kết nối với Ngân Hà</h2>
<dl class="contact-data"><div><dt>Điện thoại tư vấn</dt><dd><a href="tel:{{ $phone }}">{{ $site['phone'] }}</a></dd></div><div><dt>Email</dt><dd><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></dd></div><div><dt>Văn phòng</dt><dd class="address">{{ $site['address'] }}</dd></div></dl>
<a class="text-link" href="https://www.google.com/maps/search/?{{ http_build_query(['api' => 1, 'query' => $site['address']]) }}" target="_blank" rel="noopener noreferrer">Tìm đường đến văn phòng {{ icon() }}</a>
<p><a class="text-link" href="https://zalo.me/{{ $phone }}" target="_blank" rel="noopener noreferrer">Trao đổi qua Zalo {{ icon() }}</a></p>
</div>
<form class="contact-form" id="lien-he-form" action="/lien-he" method="post">
@csrf
<h2>Thông tin cần tư vấn</h2>
<div class="form-grid">
<label class="field">Họ và tên *<input name="name" autocomplete="name" required maxlength="100" placeholder="Nguyễn Văn An" value="{{ old('name') }}"></label>
<label class="field">Số điện thoại *<input name="phone" type="tel" autocomplete="tel" required maxlength="24" placeholder="Số điện thoại liên hệ" value="{{ old('phone') }}"></label>
<label class="field field-full">Email<input name="email" type="email" autocomplete="email" maxlength="160" placeholder="ten@doanhnghiep.vn" value="{{ old('email') }}"></label>
<label class="field field-full">Bạn đang quan tâm đến<select name="topic">@foreach ($topics as $topic)<option @selected($topic === old('topic', $selectedTopic))>{{ $topic }}</option>@endforeach</select></label>
<label class="field field-full">Nội dung trao đổi<textarea name="message" maxlength="2500" placeholder="Loại hình công trình, vị trí, công suất dự kiến hoặc nhu cầu của bạn…">{{ old('message') }}</textarea></label>
{{-- Ô ẩn chống bot: người dùng thật không thấy và không điền. --}}
<input name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px">
</div>
<p class="form-note" id="contact-note">Thông tin được gửi trực tiếp đến Ngân Hà và chỉ dùng để liên hệ tư vấn. Các trường có dấu * là bắt buộc.</p>
<button class="btn" type="submit" aria-describedby="contact-note">Gửi yêu cầu tư vấn {{ icon() }}</button>
@if (session('sent'))
<div class="form-result" role="status" tabindex="-1">Ngân Hà đã nhận được yêu cầu của bạn và sẽ liên hệ lại sớm nhất. Bạn cũng có thể gọi {{ $site['phone'] }}.</div>
@elseif ($errors->any())
<div class="form-result" role="alert" tabindex="-1">@foreach ($errors->all() as $error){{ $error }}<br>@endforeach</div>
@endif
</form>
</div></section>
@endsection
