{{-- Thanh Lưu ở cuối form[data-guard]; admin.js hiện trạng thái và nút Bỏ thay đổi. --}}
@props(['label' => 'Lưu'])
<div class="save-bar"><button class="btn">{{ $label }}</button><button type="button" class="btn quiet" data-discard hidden>Bỏ thay đổi</button><span class="save-state" role="status"></span></div>
