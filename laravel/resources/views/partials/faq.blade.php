@php
    $faqs = [
        ['Ngân Hà cung cấp những dịch vụ nào?', 'Ngân Hà thiết kế, thi công hệ thống xử lý nước và nước thải sinh hoạt, công nghiệp; tư vấn hồ sơ môi trường; cung cấp và lắp đặt thiết bị xử lý nước.'],
        ['Cần chuẩn bị gì để được tư vấn?', 'Bạn có thể cung cấp loại hình công trình, vị trí, lưu lượng dự kiến và nhu cầu xử lý. Nếu đã có bản vẽ hoặc tài liệu hiện trạng, hãy gửi thêm để đội ngũ kỹ thuật trao đổi cụ thể.'],
        ['Chi phí được xác định như thế nào?', 'Chi phí phụ thuộc vào công suất, đặc tính nguồn thải, công nghệ, mặt bằng và phạm vi công việc. Ngân Hà trao đổi thông tin và khảo sát trước khi đề xuất báo giá.'],
        ['Có hỗ trợ sau khi bàn giao không?', 'Phạm vi hướng dẫn vận hành, hỗ trợ kỹ thuật và bảo hành được thống nhất trong từng hợp đồng. Hãy trao đổi yêu cầu cụ thể với Ngân Hà trước khi triển khai.'],
    ];
@endphp
<section class="section faq-section"><div class="wrap faq-layout">
<div class="faq-copy"><h2 data-reveal>Trước khi<br>bắt đầu.</h2><p>Một vài điều bạn có thể đang quan tâm trước khi trao đổi cùng Ngân Hà.</p>
<div class="faq-list">
@foreach ($faqs as [$question, $answer])
<details data-reveal><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>
@endforeach
</div></div>
<figure class="faq-photo" data-reveal>{{ photo(asset_image('pipework'), 'Chi tiết đường ống tại công trình Ngân Hà') }}<figcaption>Chú trọng từng kết nối.<br>Vững vàng cả hệ thống.</figcaption></figure>
</div></section>
