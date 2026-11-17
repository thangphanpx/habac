<?php

namespace App\Support;

/** Ánh xạ URL .html của bản tĩnh và URL của website nganhaec.com cũ sang URL mới (giống quy tắc trong scripts/build.py). */
final class LegacyUrl
{
    private const PAGES = ['dich-vu', 'thiet-bi', 'gioi-thieu', 'du-an', 'lien-he'];

    private const LEGACY_ROOTS = ['dichvu', 'sanpham', 'nganh', 'nhomnganh', 'gioithieu', 'lienhe', 'thuvienanh'];

    public static function target(string $path): ?string
    {
        $path = preg_replace('#^nganhaec\.com/#', '', ltrim($path, '/'));
        if (! str_ends_with($path, '.html')) {
            return null;
        }
        $clean = substr($path, 0, -strlen('.html'));
        if ($clean === 'index') {
            return '/';
        }
        $segments = explode('/', $clean);
        $root = $segments[0];
        $maxDepth = in_array($root, ['dich-vu', 'thiet-bi'], true) ? 2 : 1;
        if (in_array($root, self::PAGES, true) && count($segments) <= $maxDepth) {
            return "/{$clean}";
        }
        if (! self::startsWithAny($root, self::LEGACY_ROOTS)) {
            return null;
        }

        return self::legacyTarget($clean, end($segments));
    }

    private static function legacyTarget(string $path, string $name): string
    {
        return match (true) {
            str_starts_with($name, 'gioithieu') => '/gioi-thieu',
            str_starts_with($name, 'lienhe') => '/lien-he',
            str_starts_with($name, 'thuvienanh') => '/du-an',
            str_contains($path, 'sanpham/') => "/thiet-bi/{$name}",
            str_contains($name, 'thiet-bi-') => '/thiet-bi',
            str_contains($name, 'tu-van-') => '/dich-vu/tu-van-ho-so-moi-truong',
            str_contains($name, 'cong-nghiep') => '/dich-vu/xu-ly-nuoc-thai-cong-nghiep',
            str_contains($name, 'sinh-hoat') => '/dich-vu/xu-ly-nuoc-thai-sinh-hoat',
            default => '/dich-vu',
        };
    }

    private static function startsWithAny(string $value, array $prefixes): bool
    {
        return array_any($prefixes, fn (string $prefix) => str_starts_with($value, $prefix));
    }
}
