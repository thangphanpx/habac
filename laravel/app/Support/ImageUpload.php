<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/** Kiểm tra và lưu ảnh tải lên từ trang quản trị. */
final class ImageUpload
{
    /** `image` kiểm tra nội dung file (không tin tên/đuôi file) và không nhận SVG. */
    public const RULES = ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'];

    /** @return array<string, string> */
    public static function messages(string $field): array
    {
        return [
            "{$field}.max" => 'Ảnh lớn hơn 5 MB. Hãy chọn ảnh nhỏ hơn.',
            "{$field}.image" => 'File này không phải ảnh. Hãy chọn ảnh JPG, PNG, WebP hoặc GIF.',
            "{$field}.mimes" => 'Hãy chọn ảnh JPG, PNG, WebP hoặc GIF.',
        ];
    }

    public static function store(UploadedFile $file): string
    {
        // Tên ngẫu nhiên + đuôi suy ra từ nội dung file.
        $name = Str::uuid().'.'.$file->extension();
        $file->move(public_path('uploads'), $name);

        return "/uploads/{$name}";
    }
}
