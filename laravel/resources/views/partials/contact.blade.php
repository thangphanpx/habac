@php($phone = phone_digits($site['phone']))
<div class="wrap contact">
<div>
<p class="eyebrow">{{ __('Liên hệ') }}</p>
<h2>{{ __('Gửi yêu cầu, nhận tư vấn và báo giá') }}</h2>
<p>{{ __('Hãy cho Ngân Hà biết loại hình công trình, vị trí và công suất dự kiến. Đội kỹ thuật sẽ liên hệ lại để làm rõ yêu cầu trước khi báo giá.') }}</p>
<div class="channels">
<a href="tel:{{ $phone }}">{{ icon('phone') }}<span><small>{{ __('Hotline tư vấn') }}</small><b>{{ $site['phone'] }}</b></span></a>
@if ($site['phone2'])<a href="tel:{{ phone_digits($site['phone2']) }}">{{ icon('phone') }}<span><small>{{ __('Hotline thứ hai') }}</small><b>{{ $site['phone2'] }}</b></span></a>@endif
<a href="https://zalo.me/{{ $phone }}" target="_blank" rel="noopener noreferrer"><span class="zalo" aria-hidden="true">Zalo</span><span><small>{{ __('Nhắn tin qua Zalo') }}</small><b>{{ $site['phone'] }}</b></span></a>
<a href="mailto:{{ $site['email'] }}">{{ icon('email') }}<span><small>Email</small><b>{{ $site['email'] }}</b></span></a>
<a href="https://www.google.com/maps/search/?{{ http_build_query(['api' => 1, 'query' => $site['address']]) }}" target="_blank" rel="noopener noreferrer">{{ icon('pin') }}<span><small>{{ __('Trụ sở chính, mở bản đồ') }}</small><b class="address">{{ $site['address'] }}</b></span></a>
</div>
</div>
<form class="contact-form" id="lien-he-form" action="{{ lurl('/lien-he') }}" method="post">
@csrf
<h3>{{ __('Biểu mẫu yêu cầu báo giá') }}</h3>
<div class="fields">
<label class="field">{{ __('Họ và tên') }} *<input name="name" autocomplete="name" required maxlength="100" value="{{ old('name') }}"></label>
<label class="field">{{ __('Số điện thoại') }} *<input name="phone" type="tel" autocomplete="tel" inputmode="tel" required maxlength="24" value="{{ old('phone') }}"></label>
<label class="field full">Email<input name="email" type="email" autocomplete="email" maxlength="160" value="{{ old('email') }}"></label>
{{-- Giá trị gửi lên và lưu trong database luôn là tiếng Việt; chỉ nhãn hiển thị được dịch. --}}
<label class="field full">{{ __('Nhu cầu của bạn') }}<select name="topic">@foreach (\App\Support\Roles::CONTACT_TOPICS as $topic)<option value="{{ $topic }}" @selected($topic === old('topic', request()->query('dich-vu')))>{{ __($topic) }}</option>@endforeach</select></label>
<label class="field full">{{ __('Nội dung') }}<textarea name="message" maxlength="2500" placeholder="{{ __('Loại hình công trình, vị trí, công suất dự kiến…') }}">{{ old('message') }}</textarea></label>
{{-- Ô ẩn chống bot: người dùng thật không thấy và không điền. --}}
<input name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px">
</div>
<p class="form-note" id="contact-note">{{ __('Thông tin được gửi trực tiếp đến Ngân Hà và chỉ dùng để liên hệ tư vấn. Các trường có dấu * là bắt buộc.') }}</p>
<button class="btn" type="submit" aria-describedby="contact-note">{{ __('Gửi yêu cầu báo giá') }} {{ icon() }}</button>
@if (session('sent'))
<div class="form-result" role="status" tabindex="-1">{{ __('Ngân Hà đã nhận được yêu cầu của bạn và sẽ liên hệ lại sớm nhất. Bạn cũng có thể gọi') }} {{ $site['phone'] }}.</div>
@elseif ($errors->any())
<div class="form-result" role="alert" tabindex="-1">@foreach ($errors->all() as $error){{ $error }}<br>@endforeach</div>
@endif
</form>
</div>
