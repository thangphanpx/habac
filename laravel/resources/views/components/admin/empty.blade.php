{{-- Danh sách trống hoặc không tìm thấy. Nội dung thẻ: một câu <p> và một nút nếu cần. --}}
@props(['title'])
<div {{ $attributes->class('empty') }}><h2>{{ $title }}</h2>{{ $slot }}</div>
