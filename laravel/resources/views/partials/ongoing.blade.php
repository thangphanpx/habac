@if ($ongoing->isNotEmpty())
<div class="pipeline">
<div><h3>Đang triển khai</h3><p>Các hợp đồng Ngân Hà đang thực hiện, gồm cả thiết kế, xin cấp phép và thi công lắp đặt.</p></div>
<ol>
@foreach ($ongoing as $project)
<li><div><b>{{ $project->title }}</b><span>{{ $project->client }}</span></div></li>
@endforeach
</ol>
</div>
@endif
