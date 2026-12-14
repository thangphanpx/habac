@extends('layouts.site')
@section('title', __('Tin tức – Kiến thức'))
@section('description', __('Bài viết về pháp luật môi trường, quy chuẩn và kiến thức kỹ thuật xử lý nước thải, khí thải từ Ngân Hà EC.'))

@section('content')
@include('partials.intro', ['title' => __('Tin tức – Kiến thức'), 'text' => __('Pháp luật, quy chuẩn và kiến thức kỹ thuật, giúp doanh nghiệp nắm quy định và hiểu công nghệ trước khi đầu tư.')])
<section class="section"><div class="wrap">
@if ($posts->isEmpty())
<p>{{ __('Chưa có bài viết. Vui lòng quay lại sau.') }}</p>
@else
<div class="cards cards-3">
@each('partials.post-card', $posts, 'post')
</div>
@endif
</div></section>
@endsection
