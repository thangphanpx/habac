@if (blocks('pillars')->isNotEmpty())
<ul class="pillars">
@foreach (blocks('pillars') as $pillar)
<li>{{ icon($pillar->icon) }}<b>{{ $pillar->tr('title') }}</b><span>{{ $pillar->tr('text') }}</span></li>
@endforeach
</ul>
@endif
