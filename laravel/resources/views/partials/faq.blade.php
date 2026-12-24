@if (blocks('faq')->isNotEmpty())
<section class="section flush"><div class="wrap">
<div class="head"><div><p class="eyebrow">{{ t('Câu hỏi thường gặp') }}</p><h2>{{ t('Trước khi bắt đầu') }}</h2></div><p>{{ t('Một vài điều doanh nghiệp thường hỏi trước khi trao đổi cùng Ngân Hà.') }}</p></div>
<div class="faq">
@foreach (blocks('faq') as $item)
<details><summary>{{ $item->tr('title') }}</summary><p>{{ $item->tr('text') }}</p></details>
@endforeach
</div>
</div></section>
@endif
