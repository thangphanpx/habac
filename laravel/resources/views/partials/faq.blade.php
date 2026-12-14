@php
    $faqs = [
        ['Ngân Hà cung cấp những dịch vụ nào?', 'Ngân Hà tư vấn hồ sơ môi trường; thiết kế, thi công hệ thống xử lý nước thải, khí thải và nước cấp; vận hành, bảo trì; cung cấp và lắp đặt thiết bị, vật tư.'],
        ['Cần chuẩn bị gì để được tư vấn?', 'Bạn có thể cung cấp loại hình công trình, vị trí, lưu lượng dự kiến và nhu cầu xử lý. Nếu đã có bản vẽ hoặc tài liệu hiện trạng, hãy gửi thêm để đội ngũ kỹ thuật trao đổi cụ thể.'],
        ['Chi phí được xác định như thế nào?', 'Chi phí phụ thuộc vào công suất, đặc tính nguồn thải, công nghệ, mặt bằng và phạm vi công việc. Ngân Hà trao đổi thông tin và khảo sát trước khi đề xuất báo giá.'],
        ['Có hỗ trợ sau khi bàn giao không?', 'Phạm vi hướng dẫn vận hành, hỗ trợ kỹ thuật và bảo hành được thống nhất trong từng hợp đồng. Hãy trao đổi yêu cầu cụ thể với Ngân Hà trước khi triển khai.'],
    ];
@endphp
<section class="section flush"><div class="wrap">
<div class="head"><div><p class="eyebrow">{{ __('Câu hỏi thường gặp') }}</p><h2>{{ __('Trước khi bắt đầu') }}</h2></div><p>{{ __('Một vài điều doanh nghiệp thường hỏi trước khi trao đổi cùng Ngân Hà.') }}</p></div>
<div class="faq">
@foreach ($faqs as [$question, $answer])
<details><summary>{{ __($question) }}</summary><p>{{ __($answer) }}</p></details>
@endforeach
</div>
</div></section>
