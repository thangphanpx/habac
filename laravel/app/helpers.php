<?php

use App\Models\Block;
use App\Models\Technology;
use App\Support\PageTexts;
use App\Support\Roles;
use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;

/** SVG icon nét mảnh (bộ Lucide), dùng chung cho toàn website. */
function icon(string $name = 'arrow'): HtmlString
{
    $paths = [
        'arrow' => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
        'phone' => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
        'email' => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
        'pin' => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
        'check' => '<path d="M20 6 9 17l-5-5"/>',
        'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>',
        'moon' => '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>',
        'file' => '<path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/>',
        'layers' => '<path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"/><path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"/><path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"/>',
        'hat' => '<path d="M2 18a1 1 0 0 0 1 1h18a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v2z"/><path d="M10 10V5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5"/><path d="M4 15v-3a6 6 0 0 1 6-6"/><path d="M14 6a6 6 0 0 1 6 6v3"/>',
        'wrench' => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
        'drop' => '<path d="M12 22a7 7 0 0 0 7-7c0-2-1-3.9-3-5.5s-3.5-4-4-6.5c-.5 2.5-2 4.9-4 6.5C6 11.1 5 13 5 15a7 7 0 0 0 7 7z"/>',
        'factory' => '<path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1M12 18h1M7 18h1"/>',
        'wind' => '<path d="M17.7 7.7a2.5 2.5 0 1 1 1.8 4.3H2"/><path d="M9.6 4.6A2 2 0 1 1 11 8H2"/><path d="M12.6 19.4A2 2 0 1 0 14 16H2"/>',
        'reuse' => '<path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/>',
        'shield' => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
        'award' => '<circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>',
        'leaf' => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>',
        'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'flask' => '<path d="M10 2v7.527a2 2 0 0 1-.211.896L4.72 20.55a1 1 0 0 0 .9 1.45h12.76a1 1 0 0 0 .9-1.45l-5.069-10.127A2 2 0 0 1 14 9.527V2"/><path d="M8.5 2h7M7 16h10"/>',
        'home' => '<path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .7-1.5l7-6a2 2 0 0 1 2.6 0l7 6A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
        'inbox' => '<path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>',
        'building' => '<path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2M10 6h4M10 10h4M10 14h4M10 18h4"/>',
        'image' => '<rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.09-3.09a2 2 0 0 0-2.82 0L6 21"/>',
        'news' => '<path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8M15 18h-5M10 6h8v4h-8z"/>',
        'window' => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="M2 9h20M6 6.5h.01M9 6.5h.01"/>',
        'plus' => '<path d="M5 12h14M12 5v14"/>',
        'search' => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        'more' => '<circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/>',
        'grip' => '<path d="M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" stroke-width="3"/>',
        'up' => '<path d="m5 12 7-7 7 7M12 19V5"/>',
        'down' => '<path d="M12 5v14M19 12l-7 7-7-7"/>',
        'back' => '<path d="m12 19-7-7 7-7M19 12H5"/>',
        'sort' => '<path d="m21 16-4 4-4-4M17 20V4M3 8l4-4 4 4M7 4v16"/>',
        'trash' => '<path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M10 11v6M14 11v6"/>',
        'external' => '<path d="M15 3h6v6M10 14 21 3M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',
        'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
        'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'copy' => '<rect width="14" height="14" x="8" y="8" rx="2"/><path d="M4 16a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2"/>',
        'alert' => '<circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>',
        'pencil' => '<path d="M21.17 6.81a1 1 0 0 0-3.98-3.98L3.84 16.17a2 2 0 0 0-.5.83l-1.32 4.35a.5.5 0 0 0 .62.62l4.35-1.32a2 2 0 0 0 .83-.5zM15 5l4 4"/>',
        'chat' => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
        'eye' => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
        'eye-off' => '<path d="M9.9 5.2A10 10 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-2.2 3.1M6.6 6.6A17 17 0 0 0 2 12s3.5 7 10 7a10 10 0 0 0 5.4-1.6M9.9 9.9a3 3 0 0 0 4.2 4.2M3 3l18 18"/>',
        'clip' => '<path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/>',
        'stop' => '<rect width="10" height="10" x="7" y="7" rx="1.5" fill="currentColor"/>',
        'minimize' => '<path d="m6 9 6 6 6-6"/>',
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

/** File CSS, JS trong public/assets kèm giờ sửa file, để trình duyệt không dùng lại bản cũ sau khi cập nhật website. */
function versioned_asset(string $file): string
{
    return "/assets/{$file}?v=".(@filemtime(public_path("assets/{$file}")) ?: 0); // thiếu file thì chỉ mất file đó, không hỏng cả trang
}

/** Đọc dữ liệu một lần mỗi request. Không dùng once() vì nó giữ giá trị cũ qua nhiều request trong cùng tiến trình (test, worker). */
function per_request(string $key, Closure $load): mixed
{
    $memo = request()->attributes;
    if (! $memo->has($key)) {
        $memo->set($key, $load());
    }

    return $memo->get($key);
}

/**
 * Chữ của trang sửa được trong quản trị; $key là câu tiếng Việt gốc. Luôn gọi với chuỗi viết thẳng trong dấu nháy đơn
 * để PageTexts tìm thấy. Chữ thuộc khung cố định (menu, nút, form) dùng __().
 */
function t(string $key, array $replace = []): string
{
    $text = PageTexts::override($key, app()->getLocale());
    if ($text === null) {
        $text = __($key, $replace);
    } else {
        $pairs = [];
        foreach ($replace as $name => $value) {
            $pairs[":{$name}"] = $value;
        }
        $text = strtr($text, $pairs);
    }

    return request()->attributes->get('preview') ? PageTexts::mark($key, $text, $replace) : $text;
}

/** Ảnh cố định của trang, đổi được trong quản trị; $name là tên ảnh gốc trong public/assets/images. */
function page_image(string $name): string
{
    $key = PageTexts::IMAGE_PREFIX.$name;
    $src = PageTexts::override($key, 'vi') ?? asset_image($name);

    return request()->attributes->get('preview') ? $src.'#'.md5($key) : $src;
}

/** Các mục đang hiển thị của một danh sách (xem App\Support\ContentTypes). */
function blocks(string $list): Collection
{
    return per_request('blocks', fn () => Block::visible()->get()->groupBy('list'))->get($list, collect());
}

/** Nhóm ảnh (photo-groups) hoặc chuyên mục bài viết (post-categories) đang hiển thị, theo giá trị cột category. */
function categories(string $list): Collection
{
    return blocks($list)->keyBy(fn (Block $block) => $block->categoryKey());
}

function technologies(): Collection
{
    return per_request('technologies', fn () => Technology::visible()->get());
}

/** @return list<string> Nhu cầu tư vấn trong form liên hệ, luôn là tên tiếng Việt vì được lưu vào yêu cầu. */
function contact_topics(): array
{
    return blocks('topics')->pluck('title')->all() ?: Roles::CONTACT_TOPICS;
}

function phone_digits(string $phone): string
{
    return preg_replace('/\D/', '', $phone);
}

/** Đường dẫn nội bộ theo ngôn ngữ hiện tại: tiếng Anh nằm dưới /en, tiếng Việt giữ nguyên. */
function lurl(string $path = '/'): string
{
    if (app()->getLocale() !== 'en') {
        return $path;
    }

    return $path === '/' ? '/en' : '/en'.$path;
}

/** Địa chỉ của trang hiện tại ở ngôn ngữ còn lại (giữ nguyên query string). */
function lang_switch_url(): string
{
    $uri = request()->getRequestUri();
    if (app()->getLocale() !== 'en') {
        return $uri === '/' ? '/en' : '/en'.$uri;
    }
    $uri = preg_replace('#^/en(?=[/?]|$)#', '', $uri);

    return str_starts_with($uri, '/') ? $uri : '/'.$uri;
}
