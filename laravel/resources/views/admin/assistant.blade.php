{{-- Bong bóng trợ lý: ra lệnh bằng câu chữ thay cho thao tác tay. Chỉ chạy khi có JavaScript (assistant.js bỏ hidden). Cần $user. --}}
@php
    // [quyền cần có, biểu tượng, câu mẫu]; lấy 4 câu đầu hợp với quyền của người đang dùng.
    $examples = array_slice(array_filter([
        ['inquiries', 'inbox', 'Có yêu cầu tư vấn nào mới chưa xử lý?'],
        ['content', 'image', 'Thêm dự án mới từ ảnh tôi gửi kèm'],
        ['content', 'news', 'Mục nào chưa có bản English? Viết giúp tôi'],
        ['settings', 'phone', 'Đổi số điện thoại công ty thành '],
        ['content', 'pencil', 'Viết một tin về công trình vừa bàn giao'],
        ['content', 'eye-off', 'Những mục nào đang ẩn khỏi website?'],
        ['inquiries', 'search', 'Tìm các yêu cầu về xử lý khí thải'],
        ['inquiries', 'pencil', 'Ghi chú cho yêu cầu mới nhất: đã gọi, hẹn khảo sát'],
    ], fn (array $example) => $user->hasPermission($example[0])), 0, 4);
@endphp
<div class="as" data-assistant data-url="/admin/assistant" data-token="{{ csrf_token() }}" hidden>
<button type="button" class="as-orb" data-as="orb" aria-expanded="false" aria-controls="tro-ly"><span class="as-mark"><i class="as-halo"></i><i class="as-ring"></i><img src="/assets/images/mark.png" width="309" height="305" alt=""></span><span class="as-hint">Trợ lý Ngân Hà</span><span class="as-badge" data-as="badge" hidden></span></button>
<section class="as-panel" id="tro-ly" data-as="panel" role="dialog" aria-labelledby="tro-ly-ten" hidden>
<div class="as-bloom" data-as="bloom"></div>
<div class="as-sky" data-as="sky" aria-hidden="true"><canvas></canvas><b></b><b></b><b></b><i class="as-comet" data-as="comet"></i></div>
<header class="as-head"><span class="as-mark"><i class="as-halo"></i><i class="as-ring"></i><img src="/assets/images/mark.png" width="309" height="305" alt=""></span>
<div><h2 id="tro-ly-ten">Trợ lý Ngân Hà</h2><p data-as="state">Sẵn sàng</p></div>
<button type="button" data-as="new" title="Cuộc trò chuyện mới" hidden>{{ icon('plus') }}<span>Cuộc trò chuyện mới</span></button>
<button type="button" data-as="close" title="Thu nhỏ" aria-label="Thu nhỏ trợ lý">{{ icon('minimize') }}</button></header>
<div class="as-hero" data-as="hero"><p>Xin chào {{ $user->name }}</p><h3>Cần làm gì, cứ nhắn một câu.</h3></div>
<div class="as-sheet" data-as="sheet">
<div class="as-log" data-as="log" role="region" aria-label="Nội dung trò chuyện" tabindex="0">
<div class="as-start" data-as="start"><h4>Thử một việc</h4>
@foreach ($examples as [, $icon, $text])
<button type="button" data-example="{{ $text }}">{{ icon($icon) }}<span>{{ rtrim($text) }}@if (str_ends_with($text, ' '))…@endif</span></button>
@endforeach
<p>Muốn thêm, sửa hay xóa gì, trợ lý đều đưa xem trước. Bấm “Đồng ý” mới lưu.</p></div>
</div>
<button type="button" class="as-down" data-as="down" aria-label="Xuống cuối" hidden>{{ icon('down') }}</button>
<div class="as-stale" data-as="stale" role="status" hidden><span></span><button type="button" class="btn quiet small" data-as="reload">Tải lại trang</button></div>
<form class="as-form" data-as="form">
<div class="as-photos" data-as="photos" hidden></div>
<p class="as-note" data-as="note" role="alert" hidden></p>
<div class="as-box"><textarea data-as="input" rows="1" maxlength="2000" aria-label="Nhắn cho trợ lý" placeholder="Nhắn việc cần làm…" enterkeyhint="send"></textarea>
<label class="as-clip" title="Đính ảnh">{{ icon('clip') }}<input type="file" data-as="file" accept="image/*" multiple aria-label="Đính ảnh"></label>
<button class="as-send" data-as="send" aria-label="Gửi" title="Gửi">{{ icon('up') }}{{ icon('stop') }}</button></div>
</form>
<div class="as-drop">{{ icon('image') }}Thả ảnh vào đây</div>
</div>
<p class="sr" data-as="voice" role="status"></p>
</section>
<template data-as="icons">@foreach (['plus', 'pencil', 'trash', 'eye', 'eye-off', 'sort', 'check', 'alert', 'arrow'] as $name)<i data-icon="{{ $name }}">{{ icon($name) }}</i>@endforeach</template>
</div>
