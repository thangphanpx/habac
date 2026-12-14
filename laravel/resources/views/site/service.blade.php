@extends('layouts.site')
@section('title', $service->tr('title'))
@section('description', $service->tr('intro'))

@section('content')
@include('partials.intro', ['title' => $service->tr('title'), 'text' => $service->tr('intro'), 'parent' => ['/dich-vu', 'Dịch vụ']])
<section class="section"><div class="wrap split"><div class="prose">
<h2>{{ __('Cách Ngân Hà thực hiện') }}</h2>
<p>{{ $service->tr('description') }}</p>
<h2>{{ __('Phạm vi công việc') }}</h2>
<ul>@foreach ($service->tr('scope') as $item)<li>{{ $item }}</li>@endforeach</ul>
<h2>{{ __('Thông tin để bắt đầu') }}</h2>
<p>{{ __('Hãy chia sẻ loại hình dự án, vị trí công trình, nhu cầu hiện tại và các tài liệu bạn đã có. Đội ngũ Ngân Hà sẽ trao đổi để làm rõ yêu cầu trước khi đề xuất phương án.') }}</p>
<a class="btn btn-primary" href="{{ lurl('/lien-he') }}">{{ __('Yêu cầu báo giá') }} {{ icon() }}</a>
</div><figure>{{ photo($service->image, $service->tr('title')) }}<figcaption>{{ __('Hình ảnh trong thư viện Ngân Hà.') }}</figcaption></figure></div></section>
@include('partials.process')
@endsection
