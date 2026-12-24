@php
    $en = app()->getLocale() === 'en';
    // @section('title', ...) đã escape sẵn: giải mã một lần để {{ }} bên dưới không escape hai lần.
    $section = fn (string $name) => trim(htmlspecialchars_decode($__env->yieldContent($name), ENT_QUOTES));
    $pageTitle = $section('title').' | '.($en ? 'Ngan Ha EC' : 'Ngân Hà EC');
    $description = $section('description');
    $phone = phone_digits($site['phone']);
    $nav = [['/', 'Trang chủ'], ['/gioi-thieu', 'Giới thiệu'], ['/dich-vu', 'Dịch vụ'], ['/cong-nghe', 'Công nghệ xử lý'], ['/du-an', 'Dự án tiêu biểu'], ['/tin-tuc', 'Tin tức – Kiến thức']];
    $here = '/'.trim(preg_replace('#^en(/|$)#', '', request()->path()), '/');
    $current = fn (string $path) => $here === $path || ($path !== '/' && str_starts_with($here, $path.'/')) ? ' aria-current="page"' : '';
    $switch = lang_switch_url();
    $viUrl = $en ? $switch : request()->getRequestUri();
    $enUrl = $en ? request()->getRequestUri() : $switch;
@endphp
<!doctype html>
<html lang="{{ $en ? 'en' : 'vi' }}" id="top">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $description }}">
<meta name="theme-color" content="#0a4a24">
<link rel="canonical" href="{{ url()->current() }}">
<link rel="alternate" hreflang="vi" href="{{ url($viUrl) }}">
<link rel="alternate" hreflang="en" href="{{ url($enUrl) }}">
<link rel="icon" href="/assets/images/mark.png">
<link rel="preload" href="/assets/fonts/hanken-grotesk-variable.ttf" as="font" type="font/ttf" crossorigin>
{{-- Đặt theme trước khi vẽ trang để không nháy nền sáng. --}}
<script>try{var t=localStorage.getItem('theme')}catch(e){}document.documentElement.dataset.theme=t||(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light')</script>
<link rel="stylesheet" href="{{ versioned_asset('styles.css') }}">
<script src="{{ versioned_asset('app.js') }}" defer></script>
<noscript><link rel="stylesheet" href="{{ versioned_asset('nojs.css') }}"></noscript>
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:type" content="website">
<meta property="og:locale" content="{{ $en ? 'en_US' : 'vi_VN' }}">
</head>
<body>
<a class="skip-link" href="#main">{{ __('Đến nội dung chính') }}</a>
<div class="topbar"><div class="wrap">
<ul>
<li><a href="tel:{{ $phone }}">{{ icon('phone') }}{{ $site['phone'] }}</a></li>
<li><a href="mailto:{{ $site['email'] }}">{{ icon('email') }}{{ $site['email'] }}</a></li>
</ul>
<div class="topbar-end">
<span class="motto">{{ t('An toàn · Tin cậy · Bền vững') }}</span>
<nav class="lang" aria-label="{{ __('Ngôn ngữ') }}"><a href="{{ $viUrl }}" lang="vi" hreflang="vi"{!! $en ? '' : ' aria-current="true"' !!}>VI</a><a href="{{ $enUrl }}" lang="en" hreflang="en"{!! $en ? ' aria-current="true"' : '' !!}>EN</a></nav>
<button class="theme-toggle" type="button" aria-pressed="false" aria-label="{{ __('Giao diện tối') }}" hidden><span class="t-dark">{{ icon('moon') }}</span><span class="t-light">{{ icon('sun') }}</span></button>
</div>
</div></div>
<header class="site-header"><div class="wrap">
<a class="brand" href="{{ lurl('/') }}" aria-label="{{ __('Ngân Hà EC, trang chủ') }}"><img src="/assets/images/logo.png" width="975" height="305" alt="{{ __('Ngân Hà EC, Vững bước vươn xa') }}"></a>
<button class="menu-toggle" aria-expanded="false" aria-controls="main-nav">Menu {{ icon('menu') }}</button>
<nav class="nav" id="main-nav" aria-label="{{ __('Điều hướng chính') }}">
@foreach ($nav as [$path, $label])
<a href="{{ lurl($path) }}"{!! $current($path) !!}>{{ __($label) }}</a>
@endforeach
<a class="btn btn-primary" href="{{ lurl('/lien-he') }}"{!! $current('/lien-he') !!}>{{ __('Liên hệ báo giá') }}</a>
</nav>
</div></header>
<main id="main">
@yield('content')
</main>
@unless (in_array($here, ['/', '/lien-he'], true))
<section class="cta-band"><div class="wrap">
<div><h2>{{ t('Cần tư vấn hoặc báo giá?') }}</h2><p>{{ t('Cho Ngân Hà biết loại hình công trình, vị trí và công suất dự kiến. Đội kỹ thuật sẽ liên hệ lại.') }}</p></div>
<div class="cta-actions"><a class="btn btn-primary" href="{{ lurl('/lien-he') }}">{{ t('Yêu cầu báo giá') }} {{ icon() }}</a><a class="btn btn-outline" href="tel:{{ $phone }}">{{ icon('phone') }} {{ $site['phone'] }}</a></div>
</div></section>
@endunless
<footer class="site-footer"><div class="wrap">
<div class="footer-grid">
<div><span class="footer-logo"><img src="/assets/images/logo.png" width="975" height="305" alt="Ngân Hà EC" loading="lazy"></span><strong>{{ $site['company'] }}</strong><p>{{ $site['address'] }}@if ($site['tax_code'])<br>{{ __('Mã số thuế') }}: {{ $site['tax_code'] }}@endif</p></div>
<div><strong>{{ __('Khám phá') }}</strong><ul><li><a href="{{ lurl('/gioi-thieu') }}">{{ __('Giới thiệu') }}</a></li><li><a href="{{ lurl('/dich-vu') }}">{{ __('Dịch vụ') }}</a></li><li><a href="{{ lurl('/du-an') }}">{{ __('Dự án tiêu biểu') }}</a></li><li><a href="{{ lurl('/tin-tuc') }}">{{ __('Tin tức – Kiến thức') }}</a></li><li><a href="{{ lurl('/thiet-bi') }}">{{ __('Thiết bị, vật tư') }}</a></li></ul></div>
@if (technologies()->isNotEmpty())
<div><strong>{{ __('Công nghệ xử lý') }}</strong><ul>@foreach (technologies() as $tech)<li><a href="{{ lurl('/cong-nghe') }}#{{ $tech->slug }}">{{ $tech->tr('title') }}</a></li>@endforeach</ul></div>
@endif
<div><strong>{{ __('Liên hệ') }}</strong><ul><li><a href="tel:{{ $phone }}">{{ $site['phone'] }}</a></li>@if ($site['phone2'])<li><a href="tel:{{ phone_digits($site['phone2']) }}">{{ $site['phone2'] }}</a></li>@endif<li><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></li><li><a href="https://zalo.me/{{ $phone }}" target="_blank" rel="noopener noreferrer">{{ __('Nhắn tin qua Zalo') }}</a></li></ul></div>
</div>
<div class="footer-bottom"><span>© {{ date('Y') }} Ngân Hà EC</span><span>{{ t('Vững bước vươn xa') }}</span></div>
</div></footer>
<aside class="contact-bubbles" aria-label="{{ __('Liên hệ nhanh') }}">
<a class="b-zalo" href="https://zalo.me/{{ $phone }}" target="_blank" rel="noopener noreferrer" aria-label="{{ __('Nhắn Zalo cho Ngân Hà') }}, {{ $site['phone'] }}">Zalo</a>
<a class="b-phone" href="tel:{{ $phone }}" aria-label="{{ __('Gọi Ngân Hà') }}, {{ $site['phone'] }}">{{ icon('phone') }}</a>
</aside>
</body>
</html>
