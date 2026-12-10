@extends('layouts.site')
@section('title', 'Công nghệ xử lý')
@section('description', 'Công nghệ xử lý nước thải, khí thải, xử lý mùi và tái sử dụng nước mà Ngân Hà EC tư vấn, thiết kế và thi công.')

@section('content')
@include('partials.intro', ['title' => 'Công nghệ xử lý', 'text' => 'Nước thải, khí thải, xử lý mùi và tái sử dụng nước. Công nghệ được chọn theo nguồn thải và mặt bằng của từng công trình.'])
<section class="section"><div class="wrap">
@foreach (config('technologies') as $tech)
<article class="block" id="{{ $tech['slug'] }}">
<div><div class="card-icon">{{ icon($tech['icon']) }}</div><h2>{{ $tech['title'] }}</h2><p>{{ $tech['summary'] }}</p>
<h3>Áp dụng cho</h3><ul class="dots">@foreach ($tech['sources'] as $source)<li>{{ $source }}</li>@endforeach</ul>
<a class="btn" href="/lien-he?{{ http_build_query(['dich-vu' => $tech['topic']]) }}">Tư vấn {{ mb_strtolower($tech['title']) }} {{ icon() }}</a></div>
<ul class="methods">@foreach ($tech['methods'] as [$name, $text])<li><b>{{ $name }}</b><span>{{ $text }}</span></li>@endforeach</ul>
</article>
@endforeach
</div></section>
@include('partials.process')
@endsection
