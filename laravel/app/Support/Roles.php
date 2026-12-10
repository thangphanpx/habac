<?php

namespace App\Support;

/** Vai trò và quyền. Quyền được kiểm tra bằng Gate ở server; giao diện chỉ dùng để ẩn menu. */
final class Roles
{
    public const ROLES = [
        'admin' => ['label' => 'Quản trị viên', 'can' => ['content', 'inquiries', 'settings', 'users']],
        'editor' => ['label' => 'Biên tập nội dung', 'can' => ['content']],
        'support' => ['label' => 'Chăm sóc khách hàng', 'can' => ['inquiries']],
    ];

    public const PERMISSIONS = ['content', 'inquiries', 'settings', 'users'];

    /** Nhóm ảnh trong thư viện hình ảnh công trình. */
    public const GALLERY_CATEGORIES = [
        'water' => 'Hệ thống xử lý',
        'equipment' => 'Thiết bị & đường ống',
        'construction' => 'Thi công & lắp đặt',
    ];

    /** done/ongoing là công trình có thông tin chi tiết; các nhóm còn lại chỉ là ảnh trong thư viện. */
    public const PROJECT_CATEGORIES = [
        'done' => 'Công trình đã bàn giao',
        'ongoing' => 'Công trình đang triển khai',
        'water' => 'Ảnh: hệ thống xử lý',
        'equipment' => 'Ảnh: thiết bị & đường ống',
        'construction' => 'Ảnh: thi công & lắp đặt',
    ];

    public const POST_CATEGORIES = ['law' => 'Pháp luật', 'standard' => 'Quy chuẩn', 'tech' => 'Kiến thức kỹ thuật'];

    public const INQUIRY_STATUS = ['new' => 'Mới', 'in_progress' => 'Đang xử lý', 'done' => 'Đã xong'];

    public const CONTACT_TOPICS = ['Xử lý nước thải', 'Xử lý khí thải', 'Xử lý mùi', 'Tái sử dụng nước', 'Hồ sơ môi trường', 'Thiết bị, vật tư', 'Vận hành, bảo trì', 'Nhu cầu khác'];

    public static function allows(string $role, string $permission): bool
    {
        return in_array($permission, self::ROLES[$role]['can'] ?? [], true);
    }

    public static function label(string $role): string
    {
        return self::ROLES[$role]['label'] ?? $role;
    }
}
