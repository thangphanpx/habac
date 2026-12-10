@extends('layouts.site')
@section('title', $product->title)
@section('description', $product->body)

@section('content')
@include('partials.intro', ['title' => $product->title, 'text' => $product->use_text, 'parent' => ['/thiet-bi', 'Thiết bị, vật tư']])
<section class="section"><div class="wrap split"><div class="prose">
<h2>Thông tin lựa chọn</h2>
<p>{{ $product->body }}</p>
<h2>Yêu cầu kỹ thuật cần có</h2>
<ul>@foreach ($product->criteria as $item)<li>{{ $item }}</li>@endforeach</ul>
<h2>Tư vấn và báo giá</h2>
<p>Liên hệ Ngân Hà để xác nhận model, thông số, phụ kiện, thời gian cung cấp và phương án lắp đặt. Cấu hình cụ thể phụ thuộc vào yêu cầu của từng hệ thống.</p>
<a class="btn btn-primary" href="/lien-he?dich-vu={{ rawurlencode('Thiết bị, vật tư') }}">Yêu cầu báo giá {{ icon() }}</a>
</div><figure>{{ photo($product->image, $product->title) }}<figcaption>Liên hệ để nhận hình ảnh và thông số model cần mua.</figcaption></figure></div></section>
@endsection
