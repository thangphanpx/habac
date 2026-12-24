@extends('layouts.site')
@section('title', $post->tr('title'))
@section('description', $post->tr('excerpt'))

@section('content')
@include('partials.intro', ['title' => $post->tr('title'), 'text' => $post->tr('excerpt'), 'parent' => ['/tin-tuc', 'Tin tức – Kiến thức']])
<section class="section"><div class="wrap"><article class="article">
<p class="post-meta">@if ($category = categories('post-categories')->get($post->category))<small>{{ $category->tr('title') }}</small>@endif<time datetime="{{ $post->created_at->toDateString() }}">{{ $post->created_at->format(__('d/m/Y')) }}</time></p>
{{-- Nội dung do quản trị nhập: HTML bị escape, chỉ nhận cú pháp Markdown cơ bản. --}}
<div class="prose">{!! Str::markdown($post->tr('body'), ['html_input' => 'escape', 'allow_unsafe_links' => false]) !!}</div>
<a class="link" href="{{ lurl('/tin-tuc') }}">{{ t('Xem các bài viết khác') }} {{ icon() }}</a>
</article></div></section>
@endsection
