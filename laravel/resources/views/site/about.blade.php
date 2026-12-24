@extends('layouts.site')
@section('title', t('Giới thiệu'))
@section('description', t('Giới thiệu Ngân Hà EC: lĩnh vực hoạt động, năng lực, nhân sự và chứng chỉ trong lĩnh vực môi trường và xây dựng.'))

@section('content')
@include('partials.intro', ['title' => t('Giới thiệu Ngân Hà EC'), 'text' => t('Đơn vị tư vấn môi trường, thi công công trình xử lý môi trường và cung cấp thiết bị cho doanh nghiệp.')])
<section class="section"><div class="wrap split"><div class="prose">
<h2>{{ t('Về công ty') }}</h2>
<p>{{ t(':company (Ngân Hà EC) cung cấp dịch vụ tư vấn, thiết kế, xây dựng và lắp đặt hệ thống xử lý nước thải, khí thải, nước cấp, đồng thời cung cấp thiết bị môi trường.', ['company' => $site['company']]) }}</p>
<p>{{ t('Ngân Hà có hơn 15 năm kinh nghiệm, với đội ngũ chuyên gia và kỹ sư trong các lĩnh vực công nghệ môi trường, công nghệ sinh hóa và xây dựng.') }}</p>
<p>{{ t('Đội ngũ gồm thạc sĩ, kỹ sư, cử nhân các chuyên ngành môi trường, hóa phân tích, cấp thoát nước, xây dựng và điện, cùng các chuyên gia cộng tác đến từ trường đại học và trung tâm nghiên cứu trong nước.') }}</p>
@if (blocks('pillars')->isNotEmpty())
<h2>{{ t('Tiêu chí làm việc') }}</h2>
@include('partials.pillars')
@endif
</div><figure>{{ photo(page_image('pipework'), t('Đường ống công nghệ tại công trình')) }}<figcaption>{{ t('Hình ảnh công trình trong thư viện Ngân Hà.') }}</figcaption></figure></div></section>

@if (blocks('fields')->isNotEmpty())
<section class="section tech"><div class="wrap">
<div class="head"><div><p class="eyebrow">{{ t('Lĩnh vực hoạt động') }}</p><h2>{{ t('Ba mảng công việc chính') }}</h2></div><p>{{ t('Doanh nghiệp có thể làm việc với Ngân Hà ở một mảng riêng lẻ hoặc giao trọn gói từ hồ sơ đến công trình.') }}</p></div>
<div class="cards cards-3">
@foreach (blocks('fields') as $field)
<article class="card"><div class="card-icon">{{ icon($field->icon) }}</div><div><h3>{{ $field->tr('title') }}</h3><ul class="dots">@foreach ($field->tr('lines') ?? [] as $line)<li>{{ $line }}</li>@endforeach</ul></div></article>
@endforeach
</div>
</div></section>
@endif
@include('partials.capability')
@include('partials.process')
@endsection
