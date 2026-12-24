@extends('layouts.site')
@section('title', t('Giải pháp xử lý môi trường trọn gói'))
@section('description', t('Ngân Hà EC tư vấn hồ sơ môi trường, thiết kế, thi công và vận hành hệ thống xử lý nước thải, khí thải, nước cấp cho doanh nghiệp.'))

@php($serviceIcons = ['file', 'layers', 'hat', 'wrench'])
@section('content')
<section class="hero"><div class="wrap">
<div>
<p class="hero-tag">{{ t('Tư vấn · Thiết kế · Thi công · Vận hành') }}</p>
<h1>{{ t('Giải pháp') }} <em>{{ t('xử lý môi trường') }}</em><br>{{ t('trọn gói cho doanh nghiệp') }}</h1>
<p class="hero-lead">{{ t('Ngân Hà EC tư vấn hồ sơ môi trường, thiết kế và thi công hệ thống xử lý nước thải, khí thải, nước cấp. Một đầu mối từ khảo sát đến khi hệ thống vận hành đạt quy chuẩn.') }}</p>
<div class="hero-actions">
<a class="btn btn-primary" href="{{ lurl('/lien-he') }}">{{ t('Yêu cầu báo giá') }} {{ icon() }}</a>
<a class="btn btn-ghost" href="{{ lurl('/du-an') }}">{{ t('Xem dự án tiêu biểu') }}</a>
</div>
@if (blocks('highlights')->isNotEmpty())
<ul class="hero-points">
@foreach (blocks('highlights') as $point)
<li>{{ icon('check') }}{{ $point->tr('title') }}</li>
@endforeach
</ul>
@endif
</div>
<div class="hero-photo">
{{ photo(page_image('system'), t('Cụm bồn lọc và đường ống công nghệ tại một công trình của Ngân Hà'), eager: true) }}
<div class="hero-badge">{{ icon('award') }}<div><b>{{ t('Chứng chỉ năng lực hoạt động xây dựng Hạng III') }}</b><span>{{ t('Số HAD-00085978') }}</span></div></div>
</div>
</div></section>

@if (blocks('stats')->isNotEmpty())
<div class="stats"><div class="wrap"><ul>
@foreach (blocks('stats') as $stat)
<li><b>{{ $stat->tr('title') }}@if ($stat->subtitle) <small>{{ $stat->tr('subtitle') }}</small>@endif</b><span>{{ $stat->tr('text') }}</span></li>
@endforeach
</ul></div></div>
@endif

<section class="section"><div class="wrap about">
<figure class="about-photo">{{ photo(page_image('tanks'), t('Cụm bồn xử lý nước đang lắp đặt tại công trình')) }}</figure>
<div>
<p class="eyebrow">{{ t('Giới thiệu') }}</p>
<h2>{{ t('Một đầu mối cho mọi nhu cầu môi trường của doanh nghiệp') }}</h2>
<p>{{ t(':company (Ngân Hà EC) hoạt động trong ba lĩnh vực: tư vấn môi trường, thi công công trình xử lý môi trường và thương mại thiết bị.', ['company' => $site['company']]) }}</p>
<p>{{ t('Đội ngũ gồm thạc sĩ, kỹ sư, cử nhân các chuyên ngành môi trường, hóa phân tích, cấp thoát nước, xây dựng và điện, cùng các chuyên gia cộng tác đến từ trường đại học và trung tâm nghiên cứu trong nước.') }}</p>
@include('partials.pillars')
<a class="link" href="{{ lurl('/gioi-thieu') }}">{{ t('Xem năng lực và hồ sơ pháp lý') }} {{ icon() }}</a>
</div>
</div></section>

<section class="section flush"><div class="wrap">
<div class="head"><div><p class="eyebrow">{{ t('Dịch vụ') }}</p><h2>{{ t('Đồng hành từ hồ sơ pháp lý đến vận hành hệ thống') }}</h2></div><p>{{ t('Doanh nghiệp có thể chọn từng hạng mục hoặc giao trọn gói. Phạm vi công việc, tiến độ và chi phí được thống nhất trước khi triển khai.') }}</p></div>
<div class="cards cards-4">
@foreach ($services as $i => $service)
<article class="card"><div class="card-icon">{{ icon($serviceIcons[$i % 4]) }}</div><h3>{{ $service->tr('title') }}</h3><p>{{ $service->tr('intro') }}</p><ul class="dots">@foreach (array_slice($service->tr('scope'), 0, 3) as $item)<li>{{ $item }}</li>@endforeach</ul><a class="link" href="{{ lurl('/dich-vu/'.$service->slug) }}" aria-label="{{ __('Tìm hiểu dịch vụ :name', ['name' => $service->tr('title')]) }}">{{ t('Tìm hiểu') }} {{ icon() }}</a></article>
@endforeach
</div>
<div class="supply"><p><b>{{ t('Cung cấp thiết bị và vật tư.') }}</b> {{ t('Máy thổi khí, bơm, máy khuấy, thiết bị phân tích môi trường, vật tư điện nước và hóa chất tiêu hao cho hệ thống xử lý.') }}</p><a class="link" href="{{ lurl('/thiet-bi') }}">{{ t('Xem danh mục thiết bị') }} {{ icon() }}</a></div>
</div></section>

@if (technologies()->isNotEmpty())
<section class="section tech"><div class="wrap">
<div class="head"><div><p class="eyebrow">{{ t('Công nghệ xử lý') }}</p><h2>{{ t('Chọn công nghệ theo nguồn thải, không theo khuôn mẫu') }}</h2></div><p>{{ t('Mỗi công trình có lưu lượng, thành phần ô nhiễm và mặt bằng khác nhau. Ngân Hà khảo sát trước, rồi mới đề xuất công nghệ và công suất.') }}</p></div>
<div class="cards cards-2">
@foreach (technologies() as $tech)
<article class="card"><div class="card-icon">{{ icon($tech->icon) }}</div><div><h3>{{ $tech->tr('title') }}</h3><p>{{ $tech->tr('summary') }}</p><ul class="chips">@foreach ($tech->tr('chips') as $chip)<li>{{ $chip }}</li>@endforeach</ul><a class="link" href="{{ lurl('/cong-nghe') }}#{{ $tech->slug }}" aria-label="{{ __('Xem công nghệ :name', ['name' => $tech->tr('title')]) }}">{{ t('Xem công nghệ') }} {{ icon() }}</a></div></article>
@endforeach
</div>
</div></section>
@endif

<section class="section"><div class="wrap">
<div class="head"><div><p class="eyebrow">{{ t('Dự án tiêu biểu') }}</p><h2>{{ t('Công trình đã bàn giao và đang triển khai') }}</h2></div><p>{{ t('Mỗi công trình đều ghi rõ công suất, công nghệ và quy chuẩn đầu ra, để doanh nghiệp dễ đối chiếu với nhu cầu của mình.') }}</p></div>
<div class="cards cards-3">
@each('partials.project-card', $projects, 'project')
</div>
@include('partials.ongoing')
@if (blocks('clients')->isNotEmpty())
<div class="clients" aria-labelledby="clients-title"><h3 id="clients-title">{{ t('Đã đồng hành cùng') }}</h3><ul>@foreach (blocks('clients') as $client)<li>{{ $client->tr('title') }}</li>@endforeach</ul></div>
@endif
<p><a class="link" href="{{ lurl('/du-an') }}">{{ t('Xem tất cả dự án và hình ảnh công trình') }} {{ icon() }}</a></p>
</div></section>

@include('partials.capability')
@include('partials.process')

@if ($posts->isNotEmpty())
<section class="section news"><div class="wrap">
<div class="head"><div><p class="eyebrow">{{ t('Tin tức – Kiến thức') }}</p><h2>{{ t('Pháp luật, quy chuẩn và kiến thức kỹ thuật') }}</h2></div><div><p>{{ t('Bài viết ngắn giúp doanh nghiệp nắm quy định và hiểu công nghệ trước khi đầu tư.') }}</p><a class="link" href="{{ lurl('/tin-tuc') }}">{{ t('Xem tất cả bài viết') }} {{ icon() }}</a></div></div>
<div class="cards cards-3">
@each('partials.post-card', $posts, 'post')
</div>
</div></section>
@endif

<section class="section" id="lien-he">@include('partials.contact')</section>
@endsection
