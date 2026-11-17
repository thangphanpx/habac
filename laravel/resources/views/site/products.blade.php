@extends('layouts.site')
@section('title', 'Thiết bị môi trường')
@section('description', 'Máy khuấy, máy thổi khí, bơm đặt cạn và bơm chìm. Tư vấn lựa chọn thiết bị môi trường.')

@section('content')
@include('partials.intro', ['title' => 'Thiết bị môi trường', 'text' => 'Lựa chọn thiết bị theo yêu cầu công nghệ. Trao đổi trực tiếp để được tư vấn model, cấu hình và báo giá.'])
<section class="section"><div class="wrap"><div class="catalog">
@foreach ($products as $product)
<article class="catalog-item" data-reveal><h2>{{ $product->title }}</h2><div><p>{{ $product->body }}</p><a class="text-link" href="/thiet-bi/{{ $product->slug }}">Thông tin thiết bị {{ icon() }}</a></div><a class="btn" href="/lien-he?dich-vu={{ rawurlencode('Thiết bị môi trường') }}">Yêu cầu báo giá</a></article>
@endforeach
</div><p class="catalog-note">Giá, thông số kỹ thuật, xuất xứ, phụ kiện và điều kiện bảo hành được xác nhận trong từng báo giá. Vui lòng gửi yêu cầu công suất và điều kiện lắp đặt để Ngân Hà tư vấn cụ thể.</p></div></section>
@endsection
