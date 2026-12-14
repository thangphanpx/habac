<section class="section capability" id="nang-luc"><div class="wrap">
<div class="head"><div><p class="eyebrow">{{ __('Năng lực') }}</p><h2>{{ __('Con người, thiết bị và pháp lý rõ ràng') }}</h2></div><p>{{ __('Thông tin trích từ hồ sơ năng lực năm 2026 của công ty.') }}</p></div>
<div class="cards cards-3">
<div class="cap">{{ icon('users') }}<h3>{{ __('Nhân sự') }}</h3><div class="figures"><div><b>02</b><span>{{ __('Trình độ trên đại học') }}</span></div><div><b>05</b><span>{{ __('Trình độ đại học') }}</span></div><div><b>15</b><span>{{ __('Công nhân kỹ thuật') }}</span></div><div><b>50</b><span>{{ __('Lao động ngắn hạn tại công trường') }}</span></div></div></div>
<div class="cap">{{ icon('flask') }}<h3>{{ __('Thiết bị phân tích') }}</h3><p>{{ __('16 thiết bị phòng thí nghiệm và bộ thiết bị đo hiện trường (pH, DO, TDS, NH₄⁺), phục vụ đo đạc và phân tích chỉ tiêu môi trường.') }}</p><ul class="chips"><li>UV-VIS Agilent Cary 60</li><li>{{ __('Cân Mettler-Toledo') }}</li><li>{{ __('Tủ sấy Memmert') }}</li><li>{{ __('Tủ ấm BOD VELP') }}</li></ul></div>
<div class="cap">{{ icon('award') }}<h3>{{ __('Hồ sơ pháp lý') }}</h3><ul class="legal">@if ($site['tax_code'])<li><b>{{ __('Giấy chứng nhận đăng ký doanh nghiệp') }}</b>{{ __('Mã số') }} {{ $site['tax_code'] }}, {{ __('Sở Kế hoạch và Đầu tư TP. Hà Nội.') }}</li>@endif<li><b>{{ __('Chứng chỉ năng lực hoạt động xây dựng') }}</b>{{ __('Số HAD-00085978, Hạng III, hiệu lực đến 27/12/2034.') }}</li></ul></div>
</div>
<div class="cap-cta"><p>{{ __('Cần trao đổi chi tiết về năng lực thực hiện cho hồ sơ thầu hoặc thẩm định nhà cung cấp?') }}</p><a class="btn btn-primary" href="{{ lurl('/lien-he') }}">{{ __('Liên hệ Ngân Hà') }} {{ icon() }}</a></div>
</div></section>
