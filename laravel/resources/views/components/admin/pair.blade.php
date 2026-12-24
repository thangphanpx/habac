{{-- Ô tiếng Việt `name` và ô English `{name}_en`. Thuộc tính khác (type, maxlength, rows…) áp dụng cho cả hai ô; English không bao giờ bắt buộc. --}}
@props(['name', 'label', 'value' => '', 'en' => '', 'hint' => '', 'enHint' => '', 'required' => false, 'when' => null])
<div class="pair" @if ($when) data-when="{{ $when }}" @endif>
<x-admin.field :$name :$label :$value :$hint :$required :attributes="$attributes" />
<x-admin.field :name="$name.'_en'" :label="$label.' (English)'" :value="$en" :hint="$enHint" class="en" lang="en" :attributes="$attributes" />
</div>
