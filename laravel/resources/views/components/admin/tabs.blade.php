{{--
Thẻ lọc có số đếm. tabs: danh sách [khóa, tên, số lượng]. Không có url: nút lọc tại chỗ theo data-tab của từng dòng (admin.js).
Có url (hàm nhận khóa, trả về địa chỉ): link lọc ở server, current là khóa đang chọn.
--}}
@props(['tabs', 'label', 'url' => null, 'current' => ''])
<div class="tabs" role="group" aria-label="{{ $label }}">
@foreach ($tabs as [$key, $text, $count])
@if ($url)
<a href="{{ $url($key) }}" @if ((string) $key === (string) $current) aria-current="true" @endif>{{ $text }} <span>{{ $count }}</span></a>
@else
<button type="button" data-tab="{{ $key }}" aria-pressed="false">{{ $text }} <span>{{ $count }}</span></button>
@endif
@endforeach
</div>
