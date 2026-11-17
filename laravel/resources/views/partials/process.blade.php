@php
    $stages = [
        ['Khảo sát & lắng nghe', 'Tiếp nhận nhu cầu, khảo sát hiện trạng và làm rõ các điều kiện kỹ thuật của công trình.', 'consulting'],
        ['Đề xuất & thống nhất', 'Trình bày phương án công nghệ, phạm vi công việc, tiến độ và chi phí để cùng thống nhất.', 'pipework'],
        ['Triển khai & kiểm soát', 'Thiết kế, thi công và lắp đặt theo phương án đã duyệt; phối hợp xuyên suốt quá trình thực hiện.', 'installation'],
        ['Bàn giao & đồng hành', 'Chạy thử, hướng dẫn vận hành và hỗ trợ kỹ thuật sau khi bàn giao hệ thống.', 'control'],
    ];
@endphp
<section class="section process-section"><div class="wrap process-layout">
<div data-reveal><h2>Rõ ràng<br>từng bước.</h2><p>Từ lần trao đổi đầu tiên đến khi hệ thống vận hành. Bạn luôn biết công trình đang ở đâu và bước tiếp theo là gì.</p></div>
<ol class="process-list">
@foreach ($stages as $i => [$stageTitle, $stageText, $stageImage])
<li data-reveal data-delay="{{ $i * 70 }}">{{ photo(asset_image($stageImage), $stageTitle) }}<h3>{{ $stageTitle }}</h3><p>{{ $stageText }}</p></li>
@endforeach
</ol>
</div></section>
