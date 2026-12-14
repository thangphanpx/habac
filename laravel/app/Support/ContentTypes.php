<?php

namespace App\Support;

use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;

/**
 * Cấu hình form quản trị cho từng loại nội dung.
 * kind: text | slug | textarea (max: số ký tự tối đa, mặc định 2000) | lines (mỗi dòng một mục) | number | checkbox | select | image
 * optional: không bắt buộc. Cột `*_en` là bản tiếng Anh; bỏ trống thì trang tiếng Anh dùng bản tiếng Việt.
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
        $enHint = 'Bản tiếng Anh không bắt buộc: bỏ trống thì trang tiếng Anh dùng bản tiếng Việt.';

        return [
            'services' => ['model' => Service::class, 'title' => 'Dịch vụ', 'fields' => [
                'title' => ['label' => 'Tên dịch vụ', 'kind' => 'text'],
                'title_en' => ['label' => 'Tên dịch vụ (English)', 'kind' => 'text', 'optional' => true, 'hint' => $enHint],
                'slug' => ['label' => 'Đường dẫn (slug)', 'kind' => 'slug', 'hint' => 'Chữ thường, số, dấu gạch ngang. Ví dụ: xu-ly-nuoc-thai-sinh-hoat'],
                'subtitle' => ['label' => 'Phụ đề', 'kind' => 'text', 'optional' => true],
                'subtitle_en' => ['label' => 'Phụ đề (English)', 'kind' => 'text', 'optional' => true],
                'image' => ['label' => 'Ảnh', 'kind' => 'image'],
                'intro' => ['label' => 'Giới thiệu ngắn', 'kind' => 'textarea'],
                'intro_en' => ['label' => 'Giới thiệu ngắn (English)', 'kind' => 'textarea', 'optional' => true],
                'description' => ['label' => 'Mô tả chi tiết', 'kind' => 'textarea'],
                'description_en' => ['label' => 'Mô tả chi tiết (English)', 'kind' => 'textarea', 'optional' => true],
                'scope' => ['label' => 'Phạm vi triển khai', 'kind' => 'lines', 'hint' => 'Mỗi dòng một mục.'],
                'scope_en' => ['label' => 'Phạm vi triển khai (English)', 'kind' => 'lines', 'hint' => 'Mỗi dòng một mục, cùng thứ tự với bản tiếng Việt.'],
            ] + $common],
            'products' => ['model' => Product::class, 'title' => 'Thiết bị', 'fields' => [
                'title' => ['label' => 'Tên thiết bị', 'kind' => 'text'],
                'title_en' => ['label' => 'Tên thiết bị (English)', 'kind' => 'text', 'optional' => true, 'hint' => $enHint],
                'slug' => ['label' => 'Đường dẫn (slug)', 'kind' => 'slug', 'hint' => 'Chữ thường, số, dấu gạch ngang. Ví dụ: may-khuay'],
                'use_text' => ['label' => 'Công dụng ngắn', 'kind' => 'text'],
                'use_text_en' => ['label' => 'Công dụng ngắn (English)', 'kind' => 'text', 'optional' => true],
                'image' => ['label' => 'Ảnh', 'kind' => 'image'],
                'body' => ['label' => 'Mô tả', 'kind' => 'textarea'],
                'body_en' => ['label' => 'Mô tả (English)', 'kind' => 'textarea', 'optional' => true],
                'criteria' => ['label' => 'Yêu cầu kỹ thuật cần có', 'kind' => 'lines', 'hint' => 'Mỗi dòng một mục.'],
                'criteria_en' => ['label' => 'Yêu cầu kỹ thuật cần có (English)', 'kind' => 'lines', 'hint' => 'Mỗi dòng một mục, cùng thứ tự với bản tiếng Việt.'],
            ] + $common],
            'projects' => ['model' => Project::class, 'title' => 'Dự án', 'fields' => [
                'category' => ['label' => 'Nhóm', 'kind' => 'select', 'options' => Roles::PROJECT_CATEGORIES, 'hint' => 'Công trình đã bàn giao hiện dạng thẻ có thông số; đang triển khai hiện dạng danh sách; nhóm "Ảnh" chỉ hiện trong thư viện hình ảnh.'],
                'title' => ['label' => 'Tên hạng mục', 'kind' => 'text', 'hint' => 'Ví dụ: Hệ thống xử lý nước thải sinh hoạt.'],
                'title_en' => ['label' => 'Tên hạng mục (English)', 'kind' => 'text', 'optional' => true, 'hint' => $enHint],
                'client' => ['label' => 'Chủ đầu tư', 'kind' => 'text', 'optional' => true, 'hint' => 'Tên chủ đầu tư dùng chung cho cả hai ngôn ngữ.'],
                'capacity' => ['label' => 'Công suất', 'kind' => 'text', 'optional' => true, 'hint' => 'Ví dụ: 250 m³/ngày đêm.'],
                'capacity_en' => ['label' => 'Công suất (English)', 'kind' => 'text', 'optional' => true, 'hint' => 'Ví dụ: 250 m³/day.'],
                'technology' => ['label' => 'Công nghệ', 'kind' => 'text', 'optional' => true],
                'technology_en' => ['label' => 'Công nghệ (English)', 'kind' => 'text', 'optional' => true],
                'standard' => ['label' => 'Quy chuẩn đầu ra', 'kind' => 'text', 'optional' => true],
                'standard_en' => ['label' => 'Quy chuẩn đầu ra (English)', 'kind' => 'text', 'optional' => true],
                'description' => ['label' => 'Phạm vi công việc / mô tả ngắn', 'kind' => 'text', 'optional' => true],
                'description_en' => ['label' => 'Phạm vi công việc / mô tả ngắn (English)', 'kind' => 'text', 'optional' => true],
                'image' => ['label' => 'Ảnh', 'kind' => 'image'],
                'position' => ['label' => 'Thứ tự hiển thị', 'kind' => 'number', 'hint' => 'Số nhỏ hiển thị trước; 3 công trình đã bàn giao đầu tiên hiện ở trang chủ.'],
            ] + $common],
            'posts' => ['model' => Post::class, 'title' => 'Tin tức – Kiến thức', 'fields' => [
                'title' => ['label' => 'Tiêu đề', 'kind' => 'text'],
                'title_en' => ['label' => 'Tiêu đề (English)', 'kind' => 'text', 'optional' => true, 'hint' => $enHint],
                'slug' => ['label' => 'Đường dẫn (slug)', 'kind' => 'slug', 'hint' => 'Chữ thường, số, dấu gạch ngang. Ví dụ: giay-phep-moi-truong'],
                'category' => ['label' => 'Chuyên mục', 'kind' => 'select', 'options' => Roles::POST_CATEGORIES],
                'excerpt' => ['label' => 'Tóm tắt', 'kind' => 'textarea', 'max' => 300],
                'excerpt_en' => ['label' => 'Tóm tắt (English)', 'kind' => 'textarea', 'max' => 300, 'optional' => true],
                'body' => ['label' => 'Nội dung', 'kind' => 'textarea', 'max' => 20000, 'hint' => 'Mỗi đoạn cách nhau một dòng trống. Dòng bắt đầu bằng "## " là tiêu đề mục, "- " là gạch đầu dòng.'],
                'body_en' => ['label' => 'Nội dung (English)', 'kind' => 'textarea', 'max' => 20000, 'optional' => true, 'hint' => 'Cùng cú pháp với bản tiếng Việt.'],
                'published' => $common['published'],
            ]],
        ];
    }
}
