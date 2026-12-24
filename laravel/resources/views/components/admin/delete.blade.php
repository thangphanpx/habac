{{-- Nút "…" chứa lệnh xóa; admin.js hỏi lại bằng hộp xác nhận trong khung trang. confirm: câu hỏi, text: hậu quả, label: chữ trên nút. --}}
@props(['action', 'confirm', 'text', 'label' => 'Xóa', 'menuLabel' => 'Thao tác khác'])
<details class="menu"><summary aria-label="{{ $menuLabel }}">{{ icon('more') }}</summary><div><form method="post" action="{{ $action }}" data-confirm="{{ $confirm }}" data-confirm-text="{{ $text }}">@csrf @method('DELETE')<button class="is-danger">{{ icon('trash') }}{{ $label }}</button></form></div></details>
