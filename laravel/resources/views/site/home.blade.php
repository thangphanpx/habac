@extends('layouts.site')
@section('title', 'Giải pháp xử lý nước thải')
@section('description', 'Thiết kế, thi công xử lý nước thải, tư vấn hồ sơ môi trường và thiết bị xử lý nước tại Ngân Hà EC.')

@section('content')
<section class="home-hero"><div class="hero-landscape">{{ photo(asset_image('river'), 'Dòng nước uốn quanh rừng ngập mặn tại Broome, Australia. Ảnh Rod Long.', eager: true) }}</div><div class="wrap hero-content"><h1>Vì dòng chảy<br>xanh.</h1><div class="hero-message"><p>Giải pháp xử lý nước và môi trường.<br>Vững kỹ thuật. Bền tương lai.</p><a class="btn btn-lime" href="/lien-he">Cùng trao đổi {{ icon() }}</a></div></div><a class="hero-discover" href="#giai-phap" aria-label="Khám phá giải pháp">Khám phá giải pháp <span aria-hidden="true">↓</span></a></section>

<section class="section belief-section"><div class="wrap belief-layout"><div class="experience" data-reveal><p class="experience-number">15<span>+</span></p><p>Năm kinh nghiệm<br>trong lĩnh vực môi trường</p><a class="text-link" href="/gioi-thieu">Câu chuyện Ngân Hà {{ icon() }}</a></div><div class="belief-copy"><h2 data-reveal>Kỹ thuật vững.<br>Đồng hành lâu dài.</h2><p class="statement" data-reveal>Hiểu nguồn nước. Hiểu công trình.<br>Để mỗi giải pháp đều có cơ sở.</p><p data-reveal>Ngân Hà kết nối tư vấn môi trường, thiết kế công nghệ và thi công thực tế. Chúng tôi bắt đầu từ điều kiện riêng của từng công trình để xây dựng hệ thống phù hợp, dễ vận hành và thuận tiện bảo trì.</p></div></div></section>

<section class="section solutions-section" id="giai-phap"><div class="wrap">
<div class="section-head"><h2 data-reveal>Đúng giải pháp.<br>Đúng nhu cầu.</h2><p data-reveal>Từ nước thải sinh hoạt đến sản xuất công nghiệp. Chọn nhu cầu của bạn để tìm hiểu phạm vi Ngân Hà có thể đồng hành.</p></div>
<div class="solution-controls" role="group" aria-label="Chọn giải pháp" hidden>
@foreach ($services as $i => $service)
<button class="solution-choice" data-solution="{{ $i }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="solution-{{ $i }}">{{ $service->title }}</button>
@endforeach
</div>
<div class="solution-panels" data-reveal>
@foreach ($services as $i => $service)
<article class="solution-panel" id="solution-{{ $i }}"><div class="solution-photo">{{ photo($service->image, $service->title) }}</div><div class="solution-copy"><h3>{{ $service->title }}</h3><p>{{ $service->description }}</p><ul>@foreach (array_slice($service->scope, 0, 3) as $item)<li>{{ $item }}</li>@endforeach</ul><a class="btn" href="/dich-vu/{{ $service->slug }}">Khám phá giải pháp {{ icon() }}</a></div></article>
@endforeach
</div>
</div></section>

<section class="section work-section"><div class="wrap">
<div class="section-head"><h2 data-reveal>Từ bản vẽ<br>đến thực tế.</h2><div data-reveal><p>Công nghệ được kiểm chứng qua từng hạng mục lắp đặt, từng kết nối và từng hệ thống hoàn thiện.</p><a class="text-link" href="/du-an">Thư viện công trình {{ icon() }}</a></div></div>
<div class="work-grid">
@foreach ($projects as $project)
<a class="project-item" href="/du-an" data-reveal><div class="photo">{{ photo($project->image, $project->title) }}</div><div class="project-caption"><h3>{{ $project->title }}</h3><p>{{ $project->description }}</p></div></a>
@endforeach
</div>
<div class="client-strip" aria-labelledby="clients-title" data-reveal><h3 id="clients-title">Đã đồng hành cùng</h3><ul class="client-list" aria-label="Các đơn vị đã đồng hành"><li>Arrow Genetics</li><li>PNG Việt Nam</li><li>Yamani Dynasty</li><li>Bao bì Thiên Hà</li></ul></div>
</div></section>

<section class="section equipment-section"><div class="wrap equipment-layout">
<div data-reveal><h2>Hiệu quả từ<br>từng thiết bị.</h2><p>Đúng công suất. Phù hợp công nghệ.<br>Thuận tiện vận hành và bảo trì.</p>{{ photo(asset_image('pumps'), 'Cụm thiết bị tại công trình', 'equipment-photo') }}<a class="text-link" href="/thiet-bi">Tìm thiết bị phù hợp {{ icon() }}</a></div>
<div class="equipment-list" data-reveal>
@foreach ($products as $product)
<a href="/thiet-bi/{{ $product->slug }}"><div>{{ $product->title }}<span>{{ $product->use_text }}</span></div><span class="equipment-indicator" aria-hidden="true">↗</span></a>
@endforeach
</div>
</div></section>
@include('partials.process')
@include('partials.faq')
@endsection
