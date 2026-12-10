<?php

namespace App\Support;

use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;

/**
 * Cấu hình form quản trị cho từng loại nội dung.
 * kind: text | slug | textarea (max: số ký tự tối đa, mặc định 2000) | lines (mỗi dòng một mục) | number | checkbox | select | image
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
            'projects' => ['model' => Project::class, 'title' => 'Dự án', 'fields' => [
                'category' => ['label' => 'Nhóm', 'kind' => 'select', 'options' => Roles::PROJECT_CATEGORIES, 'hint' => 'Công trình đã bàn giao hiện dạng thẻ có thông số; đang triển khai hiện dạng danh sách; nhóm "Ảnh" chỉ hiện trong thư viện hình ảnh.'],
                'title' => ['label' => 'Tên hạng mục', 'kind' => 'text', 'hint' => 'Ví dụ: Hệ thống xử lý nước thải sinh hoạt.'],
                'client' => ['label' => 'Chủ đầu tư', 'kind' => 'text', 'optional' => true],
                'capacity' => ['label' => 'Công suất', 'kind' => 'text', 'optional' => true, 'hint' => 'Ví dụ: 250 m³/ngày đêm.'],
                'technology' => ['label' => 'Công nghệ', 'kind' => 'text', 'optional' => true],
                'standard' => ['label' => 'Quy chuẩn đầu ra', 'kind' => 'text', 'optional' => true],
                'description' => ['label' => 'Phạm vi công việc / mô tả ngắn', 'kind' => 'text', 'optional' => true],
                'image' => ['label' => 'Ảnh', 'kind' => 'image'],
                'position' => ['label' => 'Thứ tự hiển thị', 'kind' => 'number', 'hint' => 'Số nhỏ hiển thị trước; 3 công trình đã bàn giao đầu tiên hiện ở trang chủ.'],
            ] + $common],
            'posts' => ['model' => Post::class, 'title' => 'Tin tức – Kiến thức', 'fields' => [
                'title' => ['label' => 'Tiêu đề', 'kind' => 'text'],
                'slug' => ['label' => 'Đường dẫn (slug)', 'kind' => 'slug', 'hint' => 'Chữ thường, số, dấu gạch ngang. Ví dụ: giay-phep-moi-truong'],
                'category' => ['label' => 'Chuyên mục', 'kind' => 'select', 'options' => Roles::POST_CATEGORIES],
                'excerpt' => ['label' => 'Tóm tắt', 'kind' => 'textarea', 'max' => 300],
                'body' => ['label' => 'Nội dung', 'kind' => 'textarea', 'max' => 20000, 'hint' => 'Mỗi đoạn cách nhau một dòng trống. Dòng bắt đầu bằng "## " là tiêu đề mục, "- " là gạch đầu dòng.'],
                'published' => $common['published'],
            ]],
        ];
    }
}
