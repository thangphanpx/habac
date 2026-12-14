@if ($ongoing->isNotEmpty())
<div class="pipeline">
<div><h3>{{ __('Đang triển khai') }}</h3><p>{{ __('Các hợp đồng Ngân Hà đang thực hiện, gồm cả thiết kế, xin cấp phép và thi công lắp đặt.') }}</p></div>
<ol>
@foreach ($ongoing as $project)
<li><div><b>{{ $project->tr('title') }}</b><span>{{ $project->client }}</span></div></li>
@endforeach
</ol>
</div>
@endif
