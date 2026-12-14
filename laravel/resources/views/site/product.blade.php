@extends('layouts.site')
@section('title', $product->tr('title'))
@section('description', $product->tr('body'))

@section('content')
@include('partials.intro', ['title' => $product->tr('title'), 'text' => $product->tr('use_text'), 'parent' => ['/thiet-bi', 'Thiết bị, vật tư']])
<section class="section"><div class="wrap split"><div class="prose">
<h2>{{ __('Thông tin lựa chọn') }}</h2>
<p>{{ $product->tr('body') }}</p>
<h2>{{ __('Yêu cầu kỹ thuật cần có') }}</h2>
<ul>@foreach ($product->tr('criteria') as $item)<li>{{ $item }}</li>@endforeach</ul>
<h2>{{ __('Tư vấn và báo giá') }}</h2>
<p>{{ __('Liên hệ Ngân Hà để xác nhận model, thông số, phụ kiện, thời gian cung cấp và phương án lắp đặt. Cấu hình cụ thể phụ thuộc vào yêu cầu của từng hệ thống.') }}</p>
<a class="btn btn-primary" href="{{ lurl('/lien-he') }}?dich-vu={{ rawurlencode('Thiết bị, vật tư') }}">{{ __('Yêu cầu báo giá') }} {{ icon() }}</a>
</div><figure>{{ photo($product->image, $product->tr('title')) }}<figcaption>{{ __('Liên hệ để nhận hình ảnh và thông số model cần mua.') }}</figcaption></figure></div></section>
@endsection
