{{-- Một câu hoặc một ảnh trong trình sửa trang. $item: xem PageController::edit. data-id nối với dấu trong trang xem thử (page-editor.js). --}}
@php
    $uses = array_intersect_key([
        'title' => 'Tên trang trên Google và tab trình duyệt', 'description' => 'Mô tả dưới tên trang trên Google', 'alt' => 'Lời tả ảnh cho người khiếm thị và Google',
        'sent' => 'Hiện sau khi khách gửi yêu cầu', 'empty' => 'Hiện khi chưa có nội dung nào',
    ], array_flip($item['uses']));
    $placeholders = \Illuminate\Support\Str::matchAll('/:[a-z_]+/', $item['key'])->implode(', ');
@endphp
@if ($item['image'])
@php($original = asset_image(\Illuminate\Support\Str::after($item['key'], \App\Support\PageTexts::IMAGE_PREFIX)))
@php($current = $item['row']?->vi ?? $original)
<div class="phrase is-image" data-id="{{ $hash }}" id="cau-{{ $hash }}"><img src="{{ $current }}" data-current="{{ $current }}" data-original="{{ $original }}" alt="Ảnh đang dùng">
<div class="fields"><span class="btn quiet small file-btn">{{ icon('image') }}Đổi ảnh<input type="file" name="images[{{ $hash }}]" accept="image/png,image/jpeg,image/webp,image/gif" aria-label="Chọn ảnh mới" @error("images.{$hash}") aria-invalid="true" aria-describedby="e-{{ $hash }}" @enderror></span>
@error("images.{$hash}")<span class="err" id="e-{{ $hash }}">{{ $message }}</span>@enderror
<small class="hint" data-file-name role="status">Tối đa 5 MB</small>
@if ($item['shared'])<small class="hint">Cũng đổi ở: {{ implode(', ', $item['shared']) }}</small>@endif
@if ($item['row'])<label class="check small"><input type="checkbox" name="reset_images[]" value="{{ $hash }}">Dùng lại ảnh gốc</label>@endif
</div></div>
@else
<div class="phrase" data-id="{{ $hash }}" id="cau-{{ $hash }}">
@if ($uses)<b class="small use">{{ in_array('text', $item['uses'], true) ? 'Cũng là: ' : '' }}{{ implode('; ', $uses) }}</b>@endif
@foreach (['vi' => ['Tiếng Việt', 'vi-label', $item['key']], 'en' => ['English', '', $item['en']]] as $locale => [$language, $class, $original])
@php($current = (string) old("texts.{$hash}.{$locale}", $item['row']?->{$locale} ?? $original))
<label @class(['en' => $locale === 'en'])><span class="{{ $class }}">{{ $language }}</span><textarea rows="{{ max(1, (int) ceil(mb_strlen($current) / 45)) }}" name="texts[{{ $hash }}][{{ $locale }}]" lang="{{ $locale }}" maxlength="{{ $maxLength }}" data-original="{{ $original }}" aria-label="{{ $language }}: {{ \Illuminate\Support\Str::limit($original, 60) }}" @error("texts.{$hash}.{$locale}") aria-invalid="true" aria-describedby="e-{{ $hash }}-{{ $locale }}" @enderror>{{ $current }}</textarea>@error("texts.{$hash}.{$locale}")<span class="err" id="e-{{ $hash }}-{{ $locale }}">{{ $message }}</span>@enderror</label>
@endforeach
<div class="hint"><span class="edited" @if (! $item['row']) hidden @endif>Đã sửa</span><button type="button" class="link-btn" data-restore hidden>Dùng lại câu gốc</button>
@if ($item['shared'])<span>Cũng đổi ở: {{ implode(', ', $item['shared']) }}</span>@endif
@if ($placeholders)<span>Giữ nguyên {{ $placeholders }}: website tự điền dữ liệu thật.</span>@endif
</div></div>
@endif
