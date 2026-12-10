@php
    $stages = [
        ['Khảo sát và lắng nghe', 'Tiếp nhận nhu cầu, khảo sát hiện trạng và làm rõ điều kiện kỹ thuật của công trình.'],
        ['Đề xuất và thống nhất', 'Trình bày phương án công nghệ, phạm vi công việc, tiến độ và chi phí.'],
        ['Triển khai và kiểm soát', 'Thiết kế, thi công, lắp đặt theo phương án đã duyệt, phối hợp xuyên suốt.'],
        ['Bàn giao và đồng hành', 'Chạy thử, hướng dẫn vận hành và hỗ trợ kỹ thuật sau bàn giao.'],
    ];
@endphp
<section class="section"><div class="wrap">
<div class="head"><div><p class="eyebrow">Quy trình làm việc</p><h2>Rõ ràng từng bước</h2></div><p>Từ lần trao đổi đầu tiên đến khi hệ thống vận hành, doanh nghiệp luôn biết công trình đang ở đâu và bước tiếp theo là gì.</p></div>
<ol class="steps">
@foreach ($stages as [$stageTitle, $stageText])
<li><h3>{{ $stageTitle }}</h3><p>{{ $stageText }}</p></li>
@endforeach
</ol>
</div></section>
