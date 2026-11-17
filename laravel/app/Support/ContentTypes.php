<?php

namespace App\Support;

use App\Models\Product;
use App\Models\Project;
use App\Models\Service;

/**
 * Cấu hình form quản trị cho từng loại nội dung.
 * kind: text | slug | textarea | lines (mỗi dòng một mục) | number | checkbox | select | image
 */
final class ContentTypes
{
    public static function get(string $type): array
    {
        return self::all()[$type] ?? abort(404);
    }

    private static function all(): array
    {
        $common = [
            'position' => ['label' => 'Thứ tự hiển thị', 'kind' => 'number', 'hint' => 'Số nhỏ hiển thị trước.'],
            'published' => ['label' => 'Hiển thị trên website', 'kind' => 'checkbox'],
        ];

        return [
            'services' => ['model' => Service::class, 'title' => 'Dịch vụ', 'fields' => [
                'title' => ['label' => 'Tên dịch vụ', 'kind' => 'text'],
                'slug' => ['label' => 'Đường dẫn (slug)', 'kind' => 'slug', 'hint' => 'Chữ thường, số, dấu gạch ngang. Ví dụ: xu-ly-nuoc-thai-sinh-hoat'],
                'subtitle' => ['label' => 'Phụ đề', 'kind' => 'text', 'optional' => true],
                'image' => ['label' => 'Ảnh', 'kind' => 'image'],
                'intro' => ['label' => 'Giới thiệu ngắn', 'kind' => 'textarea'],
                'description' => ['label' => 'Mô tả chi tiết', 'kind' => 'textarea'],
                'scope' => ['label' => 'Phạm vi triển khai', 'kind' => 'lines', 'hint' => 'Mỗi dòng một mục.'],
            ] + $common],
            'products' => ['model' => Product::class, 'title' => 'Thiết bị', 'fields' => [
                'title' => ['label' => 'Tên thiết bị', 'kind' => 'text'],
                'slug' => ['label' => 'Đường dẫn (slug)', 'kind' => 'slug', 'hint' => 'Chữ thường, số, dấu gạch ngang. Ví dụ: may-khuay'],
                'use_text' => ['label' => 'Công dụng ngắn', 'kind' => 'text'],
                'image' => ['label' => 'Ảnh', 'kind' => 'image'],
                'body' => ['label' => 'Mô tả', 'kind' => 'textarea'],
                'criteria' => ['label' => 'Yêu cầu kỹ thuật cần có', 'kind' => 'lines', 'hint' => 'Mỗi dòng một mục.'],
            ] + $common],
            'projects' => ['model' => Project::class, 'title' => 'Công trình', 'fields' => [
                'title' => ['label' => 'Tên công trình', 'kind' => 'text'],
                'description' => ['label' => 'Mô tả ngắn', 'kind' => 'text', 'optional' => true],
                'image' => ['label' => 'Ảnh', 'kind' => 'image'],
                'category' => ['label' => 'Nhóm', 'kind' => 'select', 'options' => Roles::PROJECT_CATEGORIES],
                'position' => ['label' => 'Thứ tự hiển thị', 'kind' => 'number', 'hint' => 'Số nhỏ hiển thị trước; 3 công trình đầu tiên hiện ở trang chủ.'],
            ] + $common],
        ];
    }
}
