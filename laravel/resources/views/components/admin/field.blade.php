{{--
Một ô nhập có nhãn, gợi ý và lỗi. Tự lấy lại dữ liệu vừa nhập (old) và lỗi theo name.
type: textarea | select | kiểu của <input>. options: [giá trị => tên], hoặc [tên nhóm => [giá trị => tên]] để có <optgroup>.
class, when nằm trên <label>; thuộc tính khác (maxlength, rows, min, autocomplete…) nằm trên ô nhập.
sent="false": form này không phải form vừa gửi, dùng khi một trang có nhiều form trùng tên ô.
--}}
@props(['name', 'label', 'value' => '', 'type' => 'text', 'options' => [], 'hint' => '', 'required' => false, 'when' => null, 'class' => '', 'sent' => true])
@php
    $value = $sent && $type !== 'password' ? old($name, $value) : $value;
    $error = $sent ? $errors->first($name) : '';
    $control = $attributes->merge(array_filter([
        'name' => $name, 'id' => $sent ? "f-{$name}" : null, 'required' => (bool) $required,
        'aria-invalid' => $error ? 'true' : null, 'aria-describedby' => $error ? "e-{$name}" : null,
    ]));
@endphp
<label class="{{ trim("field {$class}") }}" @if ($when) data-when="{{ $when }}" @endif><span>{{ $label }}@if ($required) <b aria-hidden="true">*</b>@endif</span>
@if ($type === 'textarea')
<textarea {{ $control }}>{{ $value }}</textarea>
@elseif ($type === 'select')
<select {{ $control }}>
@foreach ($options as $key => $text)
@if (is_array($text))
<optgroup label="{{ $key }}">@foreach ($text as $id => $option)<option value="{{ $id }}" @selected((string) $value === (string) $id)>{{ $option }}</option>@endforeach</optgroup>
@else
<option value="{{ $key }}" @selected((string) $value === (string) $key)>{{ $text }}</option>
@endif
@endforeach
</select>
@else
<input type="{{ $type }}" {{ $control }} @if ($type !== 'password') value="{{ $value }}" @endif>
@endif
@if ($error)<span class="err" id="e-{{ $name }}">{{ $error }}</span>@endif
@if (filled((string) $hint))<small>{{ $hint }}</small>@endif
</label>
