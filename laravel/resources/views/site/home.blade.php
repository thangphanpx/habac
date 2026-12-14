@extends('layouts.site')
@section('title', __('Giải pháp xử lý môi trường trọn gói'))
@section('description', __('Ngân Hà EC tư vấn hồ sơ môi trường, thiết kế, thi công và vận hành hệ thống xử lý nước thải, khí thải, nước cấp cho doanh nghiệp.'))

@php($serviceIcons = ['file', 'layers', 'hat', 'wrench'])
@section('content')
<section class="hero"><div class="wrap">
<div>
<p class="hero-tag">{{ __('Tư vấn · Thiết kế · Thi công · Vận hành') }}</p>
<h1>{{ __('Giải pháp') }} <em>{{ __('xử lý môi trường') }}</em><br>{{ __('trọn gói cho doanh nghiệp') }}</h1>
<p class="hero-lead">{{ __('Ngân Hà EC tư vấn hồ sơ môi trường, thiết kế và thi công hệ thống xử lý nước thải, khí thải, nước cấp. Một đầu mối từ khảo sát đến khi hệ thống vận hành đạt quy chuẩn.') }}</p>
<div class="hero-actions">
<a class="btn btn-primary" href="{{ lurl('/lien-he') }}">{{ __('Yêu cầu báo giá') }} {{ icon() }}</a>
<a class="btn btn-ghost" href="{{ lurl('/du-an') }}">{{ __('Xem dự án tiêu biểu') }}</a>
</div>
<ul class="hero-points">
<li>{{ icon('check') }}{{ __('Giải pháp tuân thủ quy chuẩn, tiêu chuẩn Việt Nam hiện hành') }}</li>
<li>{{ icon('check') }}{{ __('Chủ động trọn chuỗi: thiết kế, chế tạo, lắp đặt, chuyển giao') }}</li>
<li>{{ icon('check') }}{{ __('Hướng dẫn vận hành và hỗ trợ kỹ thuật sau bàn giao') }}</li>
</ul>
</div>
<div class="hero-photo">
{{ photo(asset_image('system'), __('Cụm bồn lọc và đường ống công nghệ tại một công trình của Ngân Hà'), eager: true) }}
<div class="hero-badge">{{ icon('award') }}<div><b>{{ __('Chứng chỉ năng lực hoạt động xây dựng Hạng III') }}</b><span>{{ __('Số') }} HAD-00085978</span></div></div>
</div>
</div></section>

<div class="stats"><div class="wrap"><ul>
<li><b>15+</b><span>{{ __('Năm kinh nghiệm trong lĩnh vực môi trường.') }}</span></li>
<li><b>{{ __('Hạng III') }}</b><span>{{ __('Chứng chỉ năng lực xây dựng: thiết kế, giám sát, thi công. Hiệu lực đến 27/12/2034.') }}</span></li>
<li><b>100%</b><span>{{ __('Cán bộ tốt nghiệp đại học và sau đại học.') }}</span></li>
<li><b>250 <small>{{ __('m³/ngày đêm') }}</small></b><span>{{ __('Công suất hệ thống xử lý nước thải đã bàn giao cho Sunrise Apparel Việt Nam.') }}</span></li>
</ul></div></div>

<section class="section"><div class="wrap about">
<figure class="about-photo">{{ photo(asset_image('tanks'), __('Cụm bồn xử lý nước đang lắp đặt tại công trình')) }}</figure>
<div>
<p class="eyebrow">{{ __('Giới thiệu') }}</p>
<h2>{{ __('Một đầu mối cho mọi nhu cầu môi trường của doanh nghiệp') }}</h2>
<p>{{ __(':company (Ngân Hà EC) hoạt động trong ba lĩnh vực: tư vấn môi trường, thi công công trình xử lý môi trường và thương mại thiết bị.', ['company' => $site['company']]) }}</p>
<p>{{ __('Đội ngũ gồm thạc sĩ, kỹ sư, cử nhân các chuyên ngành môi trường, hóa phân tích, cấp thoát nước, xây dựng và điện, cùng các chuyên gia cộng tác đến từ trường đại học và trung tâm nghiên cứu trong nước.') }}</p>
@include('partials.pillars')
<a class="link" href="{{ lurl('/gioi-thieu') }}">{{ __('Xem năng lực và hồ sơ pháp lý') }} {{ icon() }}</a>
</div>
</div></section>

<section class="section flush"><div class="wrap">
<div class="head"><div><p class="eyebrow">{{ __('Dịch vụ') }}</p><h2>{{ __('Đồng hành từ hồ sơ pháp lý đến vận hành hệ thống') }}</h2></div><p>{{ __('Doanh nghiệp có thể chọn từng hạng mục hoặc giao trọn gói. Phạm vi công việc, tiến độ và chi phí được thống nhất trước khi triển khai.') }}</p></div>
<div class="cards cards-4">
@foreach ($services as $i => $service)
<article class="card"><div class="card-icon">{{ icon($serviceIcons[$i % 4]) }}</div><h3>{{ $service->tr('title') }}</h3><p>{{ $service->tr('intro') }}</p><ul class="dots">@foreach (array_slice($service->tr('scope'), 0, 3) as $item)<li>{{ $item }}</li>@endforeach</ul><a class="link" href="{{ lurl('/dich-vu/'.$service->slug) }}" aria-label="{{ __('Tìm hiểu dịch vụ :name', ['name' => $service->tr('title')]) }}">{{ __('Tìm hiểu') }} {{ icon() }}</a></article>
@endforeach
</div>
<div class="supply"><p><b>{{ __('Cung cấp thiết bị và vật tư.') }}</b> {{ __('Máy thổi khí, bơm, máy khuấy, thiết bị phân tích môi trường, vật tư điện nước và hóa chất tiêu hao cho hệ thống xử lý.') }}</p><a class="link" href="{{ lurl('/thiet-bi') }}">{{ __('Xem danh mục thiết bị') }} {{ icon() }}</a></div>
</div></section>

<section class="section tech"><div class="wrap">
<div class="head"><div><p class="eyebrow">{{ __('Công nghệ xử lý') }}</p><h2>{{ __('Chọn công nghệ theo nguồn thải, không theo khuôn mẫu') }}</h2></div><p>{{ __('Mỗi công trình có lưu lượng, thành phần ô nhiễm và mặt bằng khác nhau. Ngân Hà khảo sát trước, rồi mới đề xuất công nghệ và công suất.') }}</p></div>
<div class="cards cards-2">
@foreach (config('technologies') as $tech)
<article class="card"><div class="card-icon">{{ icon($tech['icon']) }}</div><div><h3>{{ __($tech['title']) }}</h3><p>{{ __($tech['summary']) }}</p><ul class="chips">@foreach ($tech['chips'] as $chip)<li>{{ __($chip) }}</li>@endforeach</ul><a class="link" href="{{ lurl('/cong-nghe') }}#{{ $tech['slug'] }}" aria-label="{{ __('Xem công nghệ :name', ['name' => __($tech['title'])]) }}">{{ __('Xem công nghệ') }} {{ icon() }}</a></div></article>
@endforeach
</div>
</div></section>

<section class="section"><div class="wrap">
<div class="head"><div><p class="eyebrow">{{ __('Dự án tiêu biểu') }}</p><h2>{{ __('Công trình đã bàn giao và đang triển khai') }}</h2></div><p>{{ __('Mỗi công trình đều ghi rõ công suất, công nghệ và quy chuẩn đầu ra, để doanh nghiệp dễ đối chiếu với nhu cầu của mình.') }}</p></div>
<div class="cards cards-3">
@each('partials.project-card', $projects, 'project')
</div>
@include('partials.ongoing')
<div class="clients" aria-labelledby="clients-title"><h3 id="clients-title">{{ __('Đã đồng hành cùng') }}</h3><ul><li>Arrow Genetics</li><li>PNG Việt Nam</li><li>Yamani Dynasty</li><li>Bao bì Thiên Hà</li></ul></div>
<p><a class="link" href="{{ lurl('/du-an') }}">{{ __('Xem tất cả dự án và hình ảnh công trình') }} {{ icon() }}</a></p>
</div></section>

@include('partials.capability')
@include('partials.process')

@if ($posts->isNotEmpty())
<section class="section news"><div class="wrap">
<div class="head"><div><p class="eyebrow">{{ __('Tin tức – Kiến thức') }}</p><h2>{{ __('Pháp luật, quy chuẩn và kiến thức kỹ thuật') }}</h2></div><div><p>{{ __('Bài viết ngắn giúp doanh nghiệp nắm quy định và hiểu công nghệ trước khi đầu tư.') }}</p><a class="link" href="{{ lurl('/tin-tuc') }}">{{ __('Xem tất cả bài viết') }} {{ icon() }}</a></div></div>
<div class="cards cards-3">
@each('partials.post-card', $posts, 'post')
</div>
</div></section>
@endif

<section class="section" id="lien-he">@include('partials.contact')</section>
@endsection
