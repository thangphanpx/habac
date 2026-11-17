@php
    $pageTitle = trim($__env->yieldContent('title')).' | Ngân Hà EC';
    $description = trim($__env->yieldContent('description'));
    $phone = phone_digits($site['phone']);
    $nav = [['dich-vu', 'Giải pháp'], ['du-an', 'Công trình'], ['gioi-thieu', 'Về Ngân Hà'], ['thiet-bi', 'Thiết bị']];
    $current = fn (string $path) => request()->is($path, "{$path}/*") ? ' aria-current="page"' : '';
@endphp
<!doctype html>
<html lang="vi" id="top">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $description }}">
<meta name="theme-color" content="#153c52">
<link rel="canonical" href="{{ url()->current() }}">
<link rel="icon" href="/assets/images/logo.png">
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
<header class="site-header"><div class="wrap header-inner">
<a class="brand" href="/" aria-label="Ngân Hà EC, trang chủ"><span class="brand-name">ngân hà<span class="brand-suffix">ec</span></span><span class="brand-description">Môi trường &amp; Xây dựng</span></a>
<button class="menu-toggle" aria-expanded="false" aria-controls="main-nav">Menu {{ icon('menu') }}</button>
<nav class="nav" id="main-nav" aria-label="Điều hướng chính">
@foreach ($nav as [$path, $label])
<a href="/{{ $path }}"{!! $current($path) !!}>{{ $label }}</a>
@endforeach
<a class="btn" href="/lien-he"{!! $current('lien-he') !!}>Cùng trao đổi {{ icon() }}</a>
</nav>
</div></header>
<main id="main">
@yield('content')
</main>
<section class="contact-band"><div class="wrap"><div><h2>Bắt đầu một<br>dòng chảy mới.</h2><p>Một cuộc trao đổi hôm nay.<br>Một giải pháp phù hợp cho ngày mai.</p></div><div class="band-actions"><a class="contact-orbit" href="/lien-he" aria-label="Liên hệ tư vấn">{{ icon() }}</a><div><a class="text-link" href="/lien-he">Cùng trao đổi</a><a class="contact-phone" href="tel:{{ $phone }}">{{ $site['phone'] }}</a></div></div></div></section>
<footer class="site-footer"><div class="wrap">
<div class="footer-grid">
<div><strong>{{ $site['company'] }}</strong><p>Giải pháp kỹ thuật hôm nay.<br>Giá trị môi trường lâu dài.</p><p class="footer-address">{{ $site['address'] }}</p></div>
<div><strong>Khám phá</strong><ul><li><a href="/gioi-thieu">Về Ngân Hà</a></li><li><a href="/dich-vu">Giải pháp môi trường</a></li><li><a href="/thiet-bi">Thiết bị xử lý nước</a></li><li><a href="/du-an">Công trình thực tế</a></li></ul></div>
<div><strong>Luôn sẵn sàng lắng nghe</strong><ul><li><a href="tel:{{ $phone }}">{{ $site['phone'] }}</a></li><li><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></li><li><a href="https://zalo.me/{{ $phone }}" target="_blank" rel="noopener noreferrer">Kết nối qua Zalo</a></li></ul></div>
</div>
<p class="footer-name">ngân hà.</p>
<div class="footer-bottom"><p>© Ngân Hà EC</p><p>Ảnh thiên nhiên: <a href="https://unsplash.com/photos/yQJfvo_9eBs" target="_blank" rel="noopener noreferrer">Rod Long / Unsplash</a></p><a href="#top">Về đầu trang {{ icon('up') }}</a></div>
</div></footer>
<aside class="contact-bubbles" aria-label="Liên hệ nhanh với Ngân Hà">
<a class="contact-bubble bubble-email" href="mailto:{{ $site['email'] }}" aria-label="Gửi email đến {{ $site['email'] }}" title="Gửi email">{{ icon('email') }}<span>Email</span></a>
<a class="contact-bubble bubble-zalo" href="https://zalo.me/{{ $phone }}" target="_blank" rel="noopener noreferrer" aria-label="Nhắn Zalo cho Ngân Hà, {{ $site['phone'] }}" title="Nhắn Zalo"><b aria-hidden="true">Zalo</b><span>Nhắn Zalo</span></a>
<a class="contact-bubble bubble-phone" href="tel:{{ $phone }}" aria-label="Gọi Ngân Hà, {{ $site['phone'] }}" title="Gọi {{ $site['phone'] }}">{{ icon('phone') }}<span>Gọi ngay</span></a>
</aside>
</body>
</html>
