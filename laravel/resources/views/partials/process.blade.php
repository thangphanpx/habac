@if (blocks('steps')->isNotEmpty())
<section class="section"><div class="wrap">
<div class="head"><div><p class="eyebrow">{{ t('Quy trình làm việc') }}</p><h2>{{ t('Rõ ràng từng bước') }}</h2></div><p>{{ t('Từ lần trao đổi đầu tiên đến khi hệ thống vận hành, doanh nghiệp luôn biết công trình đang ở đâu và bước tiếp theo là gì.') }}</p></div>
<ol class="steps">
@foreach (blocks('steps') as $step)
<li><h3>{{ $step->tr('title') }}</h3><p>{{ $step->tr('text') }}</p></li>
@endforeach
</ol>
</div></section>
@endif
