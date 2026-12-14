@extends('layouts.site')
@section('title', __('Công nghệ xử lý'))
@section('description', __('Công nghệ xử lý nước thải, khí thải, xử lý mùi và tái sử dụng nước mà Ngân Hà EC tư vấn, thiết kế và thi công.'))

@section('content')
@include('partials.intro', ['title' => __('Công nghệ xử lý'), 'text' => __('Nước thải, khí thải, xử lý mùi và tái sử dụng nước. Công nghệ được chọn theo nguồn thải và mặt bằng của từng công trình.')])
<section class="section"><div class="wrap">
@foreach (config('technologies') as $tech)
<article class="block" id="{{ $tech['slug'] }}">
<div><div class="card-icon">{{ icon($tech['icon']) }}</div><h2>{{ __($tech['title']) }}</h2><p>{{ __($tech['summary']) }}</p>
<h3>{{ __('Áp dụng cho') }}</h3><ul class="dots">@foreach ($tech['sources'] as $source)<li>{{ __($source) }}</li>@endforeach</ul>
<a class="btn" href="{{ lurl('/lien-he') }}?{{ http_build_query(['dich-vu' => $tech['topic']]) }}">{{ __('Tư vấn :name', ['name' => mb_strtolower(__($tech['title']))]) }} {{ icon() }}</a></div>
<ul class="methods">@foreach ($tech['methods'] as [$name, $text])<li><b>{{ __($name) }}</b><span>{{ __($text) }}</span></li>@endforeach</ul>
</article>
@endforeach
</div></section>
@include('partials.process')
@endsection
