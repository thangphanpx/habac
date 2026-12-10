@extends('layouts.site')
@section('title', $post->title)
@section('description', $post->excerpt)

@section('content')
@include('partials.intro', ['title' => $post->title, 'text' => $post->excerpt, 'parent' => ['/tin-tuc', 'Tin tức – Kiến thức']])
<section class="section"><div class="wrap"><article class="article">
<p class="post-meta"><small>{{ \App\Support\Roles::POST_CATEGORIES[$post->category] ?? $post->category }}</small><time datetime="{{ $post->created_at->toDateString() }}">{{ $post->created_at->format('d/m/Y') }}</time></p>
{{-- Nội dung do quản trị nhập: HTML bị escape, chỉ nhận cú pháp Markdown cơ bản. --}}
<div class="prose">{!! Str::markdown($post->body, ['html_input' => 'escape', 'allow_unsafe_links' => false]) !!}</div>
<a class="link" href="/tin-tuc">Xem các bài viết khác {{ icon() }}</a>
</article></div></section>
@endsection
