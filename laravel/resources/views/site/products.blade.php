@extends('layouts.site')
@section('title', __('Thiết bị, vật tư'))
@section('description', __('Máy khuấy, máy thổi khí, bơm đặt cạn và bơm chìm. Tư vấn lựa chọn thiết bị môi trường.'))

@section('content')
@include('partials.intro', ['title' => __('Thiết bị, vật tư'), 'text' => __('Lựa chọn thiết bị theo yêu cầu công nghệ. Trao đổi trực tiếp để được tư vấn model, cấu hình và báo giá.'), 'parent' => ['/dich-vu', 'Dịch vụ']])
<section class="section"><div class="wrap">
<div class="cards cards-3">
@foreach ($products as $product)
<article class="card"><small>{{ $product->tr('use_text') }}</small><h3>{{ $product->tr('title') }}</h3><p>{{ $product->tr('body') }}</p><a class="link" href="{{ lurl('/thiet-bi/'.$product->slug) }}" aria-label="{{ __('Thông tin thiết bị :name', ['name' => $product->tr('title')]) }}">{{ __('Thông tin thiết bị') }} {{ icon() }}</a></article>
@endforeach
</div>
<div class="supply"><p>{{ __('Giá, thông số kỹ thuật, xuất xứ, phụ kiện và điều kiện bảo hành được xác nhận trong từng báo giá. Vui lòng gửi yêu cầu công suất và điều kiện lắp đặt để Ngân Hà tư vấn cụ thể.') }}</p><a class="link" href="{{ lurl('/lien-he') }}?dich-vu={{ rawurlencode('Thiết bị, vật tư') }}">{{ __('Yêu cầu báo giá') }} {{ icon() }}</a></div>
</div></section>
@endsection
