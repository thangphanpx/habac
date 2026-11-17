@extends('layouts.site')
@section('title', $product->title)
@section('description', $product->body)

@section('content')
@include('partials.intro', ['title' => $product->title, 'text' => $product->use_text, 'parent' => ['/thiet-bi', 'Thiết bị']])
<section class="section"><div class="wrap content-split"><div class="prose">
<h2>Thông tin lựa chọn</h2>
<p>{{ $product->body }}</p>
<h2>Yêu cầu kỹ thuật cần có</h2>
<ul>@foreach ($product->criteria as $item)<li>{{ $item }}</li>@endforeach</ul>
<h2>Tư vấn &amp; báo giá</h2>
<p>Liên hệ Ngân Hà để xác nhận model, thông số, phụ kiện, thời gian cung cấp và phương án lắp đặt. Cấu hình cụ thể phụ thuộc vào yêu cầu của từng hệ thống.</p>
<a class="btn" href="/lien-he?dich-vu={{ rawurlencode('Thiết bị môi trường') }}">Yêu cầu báo giá {{ icon() }}</a>
</div><figure class="service-detail-image" data-reveal>{{ photo($product->image, $product->title) }}<figcaption>Liên hệ để nhận hình ảnh và thông số model cần mua.</figcaption></figure></div></section>
@endsection
