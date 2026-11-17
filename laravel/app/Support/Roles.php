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

    public const PROJECT_CATEGORIES = [
        'water' => 'Hệ thống xử lý',
        'equipment' => 'Thiết bị & đường ống',
        'construction' => 'Thi công & lắp đặt',
    ];

    public const INQUIRY_STATUS = ['new' => 'Mới', 'in_progress' => 'Đang xử lý', 'done' => 'Đã xong'];

    public const CONTACT_TOPICS = ['Nước thải sinh hoạt', 'Nước thải công nghiệp', 'Hồ sơ môi trường', 'Thiết bị môi trường', 'Nhu cầu khác'];

    public static function allows(string $role, string $permission): bool
    {
        return in_array($permission, self::ROLES[$role]['can'] ?? [], true);
    }

    public static function label(string $role): string
    {
        return self::ROLES[$role]['label'] ?? $role;
    }
}
