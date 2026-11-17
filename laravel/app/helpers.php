<?php

use Illuminate\Support\HtmlString;

/** SVG icon giống bản tĩnh (scripts/build.py). */
function icon(string $name = 'arrow'): HtmlString
{
    $paths = [
        'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'phone' => '<path d="M6 3H3v3c0 8.3 6.7 15 15 15h3v-3l-5-2-2 2a13 13 0 0 1-8-8l2-2-2-5Z"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'up' => '<path d="M12 19V5M6 11l6-6 6 6"/>',
        'email' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 6 9 7 9-7"/>',
    ];

    return new HtmlString('<svg class="icon" viewBox="0 0 24 24" aria-hidden="true">'.$paths[$name].'</svg>');
}

function photo(string $src, string $alt, string $class = '', bool $eager = false): HtmlString
{
    $loading = $eager ? 'eager" fetchpriority="high' : 'lazy';

    return new HtmlString(sprintf(
        '<img src="%s" width="1200" height="900" alt="%s" class="%s" loading="%s" decoding="async">',
        e($src), e($alt), e($class), $loading,
    ));
}

/** Đường dẫn ảnh có sẵn trong public/assets/images. */
function asset_image(string $name): string
{
    return "/assets/images/{$name}.webp";
}

function phone_digits(string $phone): string
{
    return preg_replace('/\D/', '', $phone);
}
