{{-- Mục có :tax_code bị ẩn khi công ty chưa khai báo mã số thuế. --}}
@php($legal = blocks('legal')->reject(fn ($item) => ! $site['tax_code'] && str_contains($item->tr('text') ?? '', ':tax_code')))
@if (blocks('figures')->isNotEmpty() || blocks('equipment')->isNotEmpty() || $legal->isNotEmpty())
<section class="section capability" id="nang-luc"><div class="wrap">
<div class="head"><div><p class="eyebrow">{{ t('Năng lực') }}</p><h2>{{ t('Con người, thiết bị và pháp lý rõ ràng') }}</h2></div><p>{{ t('Thông tin trích từ hồ sơ năng lực năm 2026 của công ty.') }}</p></div>
<div class="cards cards-3">
@if (blocks('figures')->isNotEmpty())
<div class="cap">{{ icon('users') }}<h3>{{ t('Nhân sự') }}</h3><div class="figures">@foreach (blocks('figures') as $figure)<div><b>{{ $figure->tr('title') }}</b><span>{{ $figure->tr('text') }}</span></div>@endforeach</div></div>
@endif
@if (blocks('equipment')->isNotEmpty())
<div class="cap">{{ icon('flask') }}<h3>{{ t('Thiết bị phân tích') }}</h3><p>{{ t('16 thiết bị phòng thí nghiệm và bộ thiết bị đo hiện trường (pH, DO, TDS, NH₄⁺), phục vụ đo đạc và phân tích chỉ tiêu môi trường.') }}</p><ul class="chips">@foreach (blocks('equipment') as $item)<li>{{ $item->tr('title') }}</li>@endforeach</ul></div>
@endif
@if ($legal->isNotEmpty())
<div class="cap">{{ icon('award') }}<h3>{{ t('Hồ sơ pháp lý') }}</h3><ul class="legal">@foreach ($legal as $item)<li><b>{{ $item->tr('title') }}</b>{{ str_replace(':tax_code', $site['tax_code'], $item->tr('text') ?? '') }}</li>@endforeach</ul></div>
@endif
</div>
<div class="cap-cta"><p>{{ t('Cần trao đổi chi tiết về năng lực thực hiện cho hồ sơ thầu hoặc thẩm định nhà cung cấp?') }}</p><a class="btn btn-primary" href="{{ lurl('/lien-he') }}">{{ t('Liên hệ Ngân Hà') }} {{ icon() }}</a></div>
</div></section>
@endif
