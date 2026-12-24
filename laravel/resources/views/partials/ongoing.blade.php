@if ($ongoing->isNotEmpty())
<div class="pipeline">
<div><h3>{{ t('Đang triển khai') }}</h3><p>{{ t('Các hợp đồng Ngân Hà đang thực hiện, gồm cả thiết kế, xin cấp phép và thi công lắp đặt.') }}</p></div>
<ol>
@foreach ($ongoing as $project)
<li><div><b>{{ $project->tr('title') }}</b><span>{{ $project->tr('client') }}</span></div></li>
@endforeach
</ol>
</div>
@endif
