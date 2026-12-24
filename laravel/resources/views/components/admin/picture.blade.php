{{-- Chọn ảnh, xem trước ngay (admin.js). src: ảnh đang dùng. Ô `image` (đường dẫn) do màn hình tự đặt trong "Nâng cao", không đặt id: lỗi của cả hai ô hiện ở đây. --}}
@props(['src' => '', 'name' => 'image_file', 'label' => 'Ảnh', 'required' => false, 'when' => null])
@php($error = $errors->first($name) ?: $errors->first('image'))
<div class="field picture" id="f-image" @if ($when) data-when="{{ $when }}" @endif><span>{{ $label }}@if ($required) <b aria-hidden="true">*</b>@endif</span>
<img @if ($src) src="{{ $src }}" @else hidden @endif alt="Ảnh đang dùng">
<span class="btn quiet small file-btn">{{ icon('image') }}{{ $src ? 'Đổi ảnh' : 'Chọn ảnh' }}<input type="file" name="{{ $name }}" id="f-{{ $name }}" accept="image/png,image/jpeg,image/webp,image/gif" aria-label="Chọn ảnh từ máy" @if ($error) aria-invalid="true" aria-describedby="e-{{ $name }}" @endif></span>
@if ($error)<span class="err" id="e-{{ $name }}">{{ $error }}</span>@endif
<small data-file-name role="status">JPG, PNG, WebP hoặc GIF, tối đa 5 MB. Nên dùng ảnh ngang.</small></div>
