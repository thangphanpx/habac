@php
    $pageTitle = trim($__env->yieldContent('title')).' | Ngân Hà EC';
    $description = trim($__env->yieldContent('description'));
    $phone = phone_digits($site['phone']);
    $nav = [['/', 'Trang chủ'], ['gioi-thieu', 'Giới thiệu'], ['dich-vu', 'Dịch vụ'], ['cong-nghe', 'Công nghệ xử lý'], ['du-an', 'Dự án tiêu biểu'], ['tin-tuc', 'Tin tức – Kiến thức']];
    $current = fn (string $path) => request()->is($path, "{$path}/*") ? ' aria-current="page"' : '';
@endphp
<!doctype html>
<html lang="vi" id="top">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $description }}">
<meta name="theme-color" content="#0a4a24">
<link rel="canonical" href="{{ url()->current() }}">
<link rel="icon" href="/assets/images/mark.png">
<link rel="preload" href="/assets/fonts/hanken-grotesk-variable.ttf" as="font" type="font/ttf" crossorigin>
<link rel="stylesheet" href="/assets/styles.css">
<script src="/assets/app.js" defer></script>
<noscript><link rel="stylesheet" href="/assets/nojs.css"></noscript>
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:type" content="website">
<meta property="og:locale" content="vi_VN">
</head>
<body>
<a class="skip-link" href="#main">Đến nội dung chính</a>
<div class="topbar"><div class="wrap">
<ul>
<li><a href="tel:{{ $phone }}">{{ icon('phone') }}{{ $site['phone'] }}</a></li>
@if ($site['phone2'])<li><a href="tel:{{ phone_digits($site['phone2']) }}">{{ icon('phone') }}{{ $site['phone2'] }}</a></li>@endif
<li><a href="mailto:{{ $site['email'] }}">{{ icon('email') }}{{ $site['email'] }}</a></li>
</ul>
<span class="motto">An toàn · Tin cậy · Bền vững</span>
</div></div>
<header class="site-header"><div class="wrap">
<a class="brand" href="/" aria-label="Ngân Hà EC, trang chủ"><img src="/assets/images/logo.png" width="975" height="305" alt="Ngân Hà EC, Vững bước vươn xa"></a>
<button class="menu-toggle" aria-expanded="false" aria-controls="main-nav">Menu {{ icon('menu') }}</button>
<nav class="nav" id="main-nav" aria-label="Điều hướng chính">
@foreach ($nav as [$path, $label])
<a href="/{{ ltrim($path, '/') }}"{!! $current($path) !!}>{{ $label }}</a>
@endforeach
<a class="btn btn-primary" href="/lien-he"{!! $current('lien-he') !!}>Liên hệ báo giá</a>
</nav>
</div></header>
<main id="main">
@yield('content')
</main>
@unless (request()->is('/', 'lien-he'))
<section class="cta-band"><div class="wrap">
<div><h2>Cần tư vấn hoặc báo giá?</h2><p>Cho Ngân Hà biết loại hình công trình, vị trí và công suất dự kiến. Đội kỹ thuật sẽ liên hệ lại.</p></div>
<div class="cta-actions"><a class="btn btn-primary" href="/lien-he">Yêu cầu báo giá {{ icon() }}</a><a class="btn btn-outline" href="tel:{{ $phone }}">{{ icon('phone') }} {{ $site['phone'] }}</a></div>
</div></section>
@endunless
<footer class="site-footer"><div class="wrap">
<div class="footer-grid">
<div><span class="footer-logo"><img src="/assets/images/logo.png" width="975" height="305" alt="Ngân Hà EC" loading="lazy"></span><strong>{{ $site['company'] }}</strong><p>{{ $site['address'] }}@if ($site['tax_code'])<br>Mã số thuế: {{ $site['tax_code'] }}@endif</p></div>
<div><strong>Khám phá</strong><ul><li><a href="/gioi-thieu">Giới thiệu</a></li><li><a href="/dich-vu">Dịch vụ</a></li><li><a href="/du-an">Dự án tiêu biểu</a></li><li><a href="/tin-tuc">Tin tức – Kiến thức</a></li><li><a href="/thiet-bi">Thiết bị, vật tư</a></li></ul></div>
<div><strong>Công nghệ xử lý</strong><ul>@foreach (config('technologies') as $tech)<li><a href="/cong-nghe#{{ $tech['slug'] }}">{{ $tech['title'] }}</a></li>@endforeach</ul></div>
<div><strong>Liên hệ</strong><ul><li><a href="tel:{{ $phone }}">{{ $site['phone'] }}</a></li>@if ($site['phone2'])<li><a href="tel:{{ phone_digits($site['phone2']) }}">{{ $site['phone2'] }}</a></li>@endif<li><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></li><li><a href="https://zalo.me/{{ $phone }}" target="_blank" rel="noopener noreferrer">Nhắn tin qua Zalo</a></li></ul></div>
</div>
<div class="footer-bottom"><span>© {{ date('Y') }} Ngân Hà EC</span><span>Vững bước vươn xa</span></div>
</div></footer>
<aside class="contact-bubbles" aria-label="Liên hệ nhanh">
<a class="b-zalo" href="https://zalo.me/{{ $phone }}" target="_blank" rel="noopener noreferrer" aria-label="Nhắn Zalo cho Ngân Hà, {{ $site['phone'] }}">Zalo</a>
<a class="b-phone" href="tel:{{ $phone }}" aria-label="Gọi Ngân Hà, {{ $site['phone'] }}">{{ icon('phone') }}</a>
</aside>
</body>
</html>
