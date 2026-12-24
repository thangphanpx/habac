@extends('layouts.admin')
@php
    $one = $tab === 'photo' ? 'ảnh công trình' : $config['one'] ?? mb_lcfirst($config['title']);
    $heading = ($row ? 'Sửa ' : 'Thêm ').$one;
    $fields = collect($config['fields']);
    $words = $fields->whereIn('kind', ['text', 'textarea', 'lines', 'methods'])->reject(fn (array $field, string $name) => str_ends_with($name, '_en'));
    // Dữ liệu đang lưu; các thành phần x-admin tự ưu tiên dữ liệu vừa nhập khi form có lỗi.
    $stored = fn (string $name) => is_array($row?->{$name}) ? implode("\n", $row->{$name}) : (string) $row?->{$name};
    // Không đưa ảnh tạm vào form: chuyển công trình sang "Đã bàn giao" thì phải chọn ảnh thật.
    $image = old('image', $type === 'projects' && $row?->hasPlaceholderImage() ? '' : $stored('image'));
@endphp
@section('title', $heading)

@section('head')
<x-admin.head :title="$heading" :$back :back-label="$config['title']">
@if ($viewUrl)<a class="btn quiet" href="{{ $viewUrl }}" target="_blank" rel="noopener">{{ icon('external') }}Xem trên website</a>@endif
@if ($row)<x-admin.delete action="/admin/{{ $type }}/{{ $row->id }}" :confirm="'Xóa “'.$row->title.'”?'" text="Mục này sẽ mất khỏi website và không lấy lại được. Nếu chỉ muốn tạm cất, hãy bỏ chọn “Hiện trên website” rồi bấm Lưu." />@endif
</x-admin.head>
@endsection

@section('content')
<form class="form has-side" method="post" action="/admin/{{ $type }}{{ $row ? '/'.$row->id : '' }}" enctype="multipart/form-data" data-lang="" data-guard="{{ $errors->any() ? 'dirty' : '' }}">
@csrf
@if ($row) @method('PUT') @endif
<div class="form-bar"><x-admin.languages /></div>
<div class="fields">
@foreach ($words as $name => $field)
@php($long = $field['kind'] !== 'text')
@if ($field['tools'] ?? false)
<div class="text-tools"><button type="button" class="btn quiet small" data-prefix="## " data-for="f-{{ $name }}">Đặt làm tiêu đề mục</button><button type="button" class="btn quiet small" data-prefix="- " data-for="f-{{ $name }}">Gạch đầu dòng</button></div>
@endif
<x-admin.pair :$name :label="$field['label']" :value="$stored($name)" :en="$stored($name.'_en')" :hint="$field['hint'] ?? ''" :en-hint="$name === 'title' ? 'Để trống thì trang English dùng chữ tiếng Việt.' : $field['en_hint'] ?? ''" :required="! ($field['optional'] ?? false)" :when="$field['when'] ?? null" :type="$long ? 'textarea' : 'text'" :maxlength="$field['max']" :rows="$long ? $field['rows'] ?? 2 : null" :data-methods="$field['kind'] === 'methods' ? '' : null" />
@endforeach
</div>
<aside class="form-side" aria-label="Cách hiển thị">
<label class="check"><input type="checkbox" name="published" value="1" @checked($errors->any() ? old('published') : $row->published ?? true)>{{ $config['fields']['published']['label'] }}</label>
@if ($field = $config['fields']['category'] ?? null)
<x-admin.field type="select" name="category" :label="$field['label']" :value="$group" :options="$field['options']" required><x-slot:hint><a href="/admin/{{ $field['manage'][0] }}" target="_blank" rel="noopener">{{ $field['manage'][1] }}</a></x-slot:hint></x-admin.field>
@endif
@if ($field = $config['fields']['created_at'] ?? null)
<x-admin.field type="date" name="created_at" :label="$field['label']" :value="$row?->created_at->toDateString() ?? $today" :hint="$field['hint']" required min="2000-01-01" :max="$today" />
@endif
@if ($field = $config['fields']['image'] ?? null)
<x-admin.picture :src="$image" :label="$field['label']" :when="$field['when'] ?? null" required />
@endif
@if ($field = $config['fields']['icon'] ?? null)
@php($icon = old('icon', $row->icon ?? array_key_first($field['options'])))
<fieldset id="f-icon"><legend class="legend">{{ $field['label'] }}</legend><div class="icons">@foreach ($field['options'] as $name => $label)<label title="{{ $label }}"><input type="radio" name="icon" value="{{ $name }}" aria-label="{{ $label }}" @checked($icon === $name)>{{ icon($name) }}</label>@endforeach</div></fieldset>
@endif
<details class="advanced" @if ($errors->hasAny('position', 'slug')) open @endif><summary>Nâng cao</summary><div>
@if ($field = $config['fields']['position'] ?? null)
<x-admin.field type="number" name="position" :label="$field['label']" :value="$position" :hint="$field['hint']" />
@endif
@isset($config['fields']['image'])
<label class="field"><span>Đường dẫn ảnh</span><input name="image" value="{{ $image }}"><small>Tự điền khi chọn ảnh. Thường không cần sửa.</small></label>
@endisset
@if ($field = $config['fields']['slug'] ?? null)
<x-admin.field name="slug" :label="$field['label']" :value="$stored('slug')" maxlength="120" :hint="$row ? 'Phần cuối của địa chỉ trang. Đổi thì link đã gửi cho khách sẽ hỏng.' : 'Phần cuối của địa chỉ trang. Để trống thì tự tạo từ tên.'" />
@endif
</div></details>
</aside>
<x-admin.save-bar />
</form>
@endsection
@if ($words->contains('kind', 'methods'))
@push('scripts')
<script src="{{ versioned_asset('content-form.js') }}" defer></script>
@endpush
@endif
