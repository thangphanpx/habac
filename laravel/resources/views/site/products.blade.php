@extends('layouts.site')
@section('title', 'Thiết bị, vật tư')
@section('description', 'Máy khuấy, máy thổi khí, bơm đặt cạn và bơm chìm. Tư vấn lựa chọn thiết bị môi trường.')

@section('content')
@include('partials.intro', ['title' => 'Thiết bị, vật tư', 'text' => 'Lựa chọn thiết bị theo yêu cầu công nghệ. Trao đổi trực tiếp để được tư vấn model, cấu hình và báo giá.', 'parent' => ['/dich-vu', 'Dịch vụ']])
<section class="section"><div class="wrap">
<div class="cards cards-3">
@foreach ($products as $product)
<article class="card"><small>{{ $product->use_text }}</small><h3>{{ $product->title }}</h3><p>{{ $product->body }}</p><a class="link" href="/thiet-bi/{{ $product->slug }}" aria-label="Thông tin thiết bị {{ $product->title }}">Thông tin thiết bị {{ icon() }}</a></article>
@endforeach
</div>
<div class="supply"><p>Giá, thông số kỹ thuật, xuất xứ, phụ kiện và điều kiện bảo hành được xác nhận trong từng báo giá. Vui lòng gửi yêu cầu công suất và điều kiện lắp đặt để Ngân Hà tư vấn cụ thể.</p><a class="link" href="/lien-he?dich-vu={{ rawurlencode('Thiết bị, vật tư') }}">Yêu cầu báo giá {{ icon() }}</a></div>
</div></section>
@endsection
