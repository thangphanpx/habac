@extends('layouts.site')
@section('title', t('Công nghệ xử lý'))
@section('description', t('Công nghệ xử lý nước thải, khí thải, xử lý mùi và tái sử dụng nước mà Ngân Hà EC tư vấn, thiết kế và thi công.'))

@section('content')
@include('partials.intro', ['title' => t('Công nghệ xử lý'), 'text' => t('Nước thải, khí thải, xử lý mùi và tái sử dụng nước. Công nghệ được chọn theo nguồn thải và mặt bằng của từng công trình.')])
@if (technologies()->isNotEmpty())
<section class="section"><div class="wrap">
@foreach (technologies() as $tech)
<article class="block" id="{{ $tech->slug }}">
<div><div class="card-icon">{{ icon($tech->icon) }}</div><h2>{{ $tech->tr('title') }}</h2><p>{{ $tech->tr('summary') }}</p>
@if ($tech->sources)<h3>{{ t('Áp dụng cho') }}</h3><ul class="dots">@foreach ($tech->tr('sources') as $source)<li>{{ $source }}</li>@endforeach</ul>@endif
<a class="btn" href="{{ lurl('/lien-he') }}?{{ http_build_query(['dich-vu' => $tech->title]) }}">{{ t('Tư vấn :name', ['name' => mb_strtolower($tech->tr('title'))]) }} {{ icon() }}</a></div>
<ul class="methods">@foreach ($tech->methodPairs() as [$name, $text])<li><b>{{ $name }}</b>@if ($text !== '')<span>{{ $text }}</span>@endif</li>@endforeach</ul>
</article>
@endforeach
</div></section>
@endif
@include('partials.process')
@endsection
