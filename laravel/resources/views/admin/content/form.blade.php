@extends('layouts.admin')
@section('title', $config['title'])

@section('content')
@php
    // Giá trị hiển thị: dữ liệu vừa nhập (khi lỗi) > dữ liệu đang lưu > mặc định.
    $value = function (string $name, array $field) use ($row) {
        $stored = $row?->{$name};
        $default = match ($field['kind']) {
            'lines' => implode("\n", $stored ?? []),
            'checkbox' => $row ? (bool) $stored : true,
            'number' => $stored ?? 0,
            default => $stored ?? '',
        };
        return old($name, $default);
    };
@endphp
<h1>{{ $row ? 'Sửa' : 'Thêm' }} {{ mb_strtolower($config['title']) }}</h1>
<form class="card form-grid" method="post" action="/admin/{{ $type }}{{ $row ? '/'.$row->id : '' }}" enctype="multipart/form-data">
@csrf
@if ($row) @method('PUT') @endif
@foreach ($config['fields'] as $name => $field)
@php($current = $value($name, $field))
@switch($field['kind'])
@case('checkbox')
<label class="field inline"><input type="checkbox" name="{{ $name }}" value="1" @checked($current)>{{ $field['label'] }}</label>
@break
@case('image')
<div class="field">{{ $field['label'] }}
<div class="image-field">
@if ($current)<img src="{{ $current }}" alt="">@else<div></div>@endif
<div class="form-grid">
<input type="file" name="image_file" accept="image/png,image/jpeg,image/webp,image/gif">
<input name="image" value="{{ $current }}" placeholder="/uploads/… hoặc /assets/images/…">
<small>Chọn ảnh mới (PNG/JPG/WebP/GIF, tối đa 5 MB) hoặc giữ đường dẫn ảnh hiện có.</small>
</div>
</div>
</div>
@break
@default
<label class="field">{{ $field['label'] }}
@if ($field['kind'] === 'textarea')<textarea name="{{ $name }}" maxlength="{{ $field['max'] ?? 2000 }}" @if (($field['max'] ?? 0) > 2000) rows="18" @endif @required(! ($field['optional'] ?? false))>{{ $current }}</textarea>
@elseif ($field['kind'] === 'lines')<textarea name="{{ $name }}" rows="6">{{ $current }}</textarea>
@elseif ($field['kind'] === 'number')<input type="number" name="{{ $name }}" min="0" max="9999" value="{{ $current }}" required>
@elseif ($field['kind'] === 'select')<select name="{{ $name }}">@foreach ($field['options'] as $key => $label)<option value="{{ $key }}" @selected($current === $key)>{{ $label }}</option>@endforeach</select>
@else<input name="{{ $name }}" value="{{ $current }}" @required(! ($field['optional'] ?? false))>
@endif
@isset($field['hint'])<small>{{ $field['hint'] }}</small>@endisset
</label>
@endswitch
@endforeach
<div class="actions"><button class="btn">Lưu</button><a class="btn secondary" href="/admin/{{ $type }}">Hủy</a></div>
</form>
@endsection
