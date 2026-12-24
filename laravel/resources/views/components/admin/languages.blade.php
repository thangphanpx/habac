{{-- Nút chọn ngôn ngữ, đặt trong form[data-lang=""]. Trình sửa trang chỉ hiện một ngôn ngữ mỗi lần nên dùng en="English". --}}
@props(['en' => 'Việt + English'])
<div class="seg" role="group" aria-label="Ngôn ngữ đang sửa"><button type="button" data-lang="vi" aria-pressed="true">Tiếng Việt</button><button type="button" data-lang="en" aria-pressed="false">{{ $en }} <span class="miss"></span></button></div>
