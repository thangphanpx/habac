<section class="page-intro"><div class="wrap">
<nav class="breadcrumb" aria-label="{{ __('Đường dẫn') }}"><a href="{{ lurl('/') }}">{{ __('Trang chủ') }}</a><span aria-hidden="true">/</span>@isset($parent)<a href="{{ lurl($parent[0]) }}">{{ __($parent[1]) }}</a><span aria-hidden="true">/</span>@endisset<span aria-current="page">{{ $title }}</span></nav>
<h1>{{ $title }}</h1>
<p>{{ $text }}</p>
</div></section>
