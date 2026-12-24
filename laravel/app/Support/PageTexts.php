<?php

namespace App\Support;

use App\Models\Post;
use App\Models\Product;
use App\Models\Service;
use App\Models\Text;

/**
 * Chữ và ảnh cố định của trang, sửa được trong quản trị. Bản gốc nằm ngay trong view: t('...') và page_image('...');
 * lớp này quét view để biết có những câu nào, còn bảng `texts` chỉ chứa phần đã sửa.
 */
final class PageTexts
{
    public const IMAGE_PREFIX = 'image:';

    /** Chỗ dùng không nhìn thấy khi mở trang => mẫu mã nguồn đứng ngay trước t(). Còn lại là chữ hiển thị ('text'). */
    private const HIDDEN_USES = [
        'title' => "/@section\\('title',\s*$/",
        'description' => "/@section\\('description',\s*$/",
        'alt' => "/photo\\(page_image\\('[^']*'\\),\s*$/",
        'sent' => "/@if \\(session\\('sent'\\)\\)\s*<div[^>]*>\\{\\{\s*$/",
        'empty' => "/->isEmpty\\(\\)\\)\s*<p>\\{\\{\s*$/",
    ];

    /**
     * Tên trang, các view theo thứ tự hiển thị, địa chỉ xem thử và (nếu có) loại nội dung có trang riêng cho từng mục.
     * View mới có gọi t() phải thêm vào đây hoặc vào PARTS thì mới sửa được.
     */
    private const PAGES = [
        'home' => ['Trang chủ', ['site/home', 'partials/pillars', 'partials/project-card', 'partials/ongoing', 'partials/post-card'], '/'],
        'about' => ['Giới thiệu', ['site/about', 'partials/pillars'], '/gioi-thieu'],
        'services' => ['Dịch vụ', ['site/services', 'site/service'], '/dich-vu', Service::class],
        'products' => ['Thiết bị', ['site/products', 'site/product'], '/thiet-bi', Product::class],
        'technology' => ['Công nghệ xử lý', ['site/technology'], '/cong-nghe'],
        'projects' => ['Dự án', ['site/projects', 'partials/project-card', 'partials/ongoing'], '/du-an'],
        'posts' => ['Tin tức', ['site/posts', 'partials/post-card', 'site/post'], '/tin-tuc', Post::class],
        'contact' => ['Liên hệ', ['site/contact'], '/lien-he'],
    ];

    /** Phần xuất hiện ở nhiều trang; xem thử bằng một trang có phần đó. */
    public const PARTS = [
        'capability' => ['Năng lực', ['partials/capability'], '/gioi-thieu'],
        'process' => ['Quy trình làm việc', ['partials/process'], '/dich-vu'],
        'faq' => ['Câu hỏi thường gặp', ['partials/faq'], '/dich-vu'],
        'contact-form' => ['Form liên hệ', ['partials/contact'], '/lien-he'],
        'closing' => ['Đầu trang và dải kêu gọi cuối trang', ['layouts/site', 'partials/intro'], '/dich-vu'],
        'not-found' => ['Trang báo lỗi 404', ['errors/404'], '/khong-tim-thay-trang'],
    ];

    /** Bản đã sửa của một câu (hoặc ảnh); null nếu còn dùng bản gốc. */
    public static function override(string $key, string $locale): ?string
    {
        $texts = per_request('page_texts', fn () => Text::all()->keyBy('hash'));

        return $texts->get(md5($key))?->{$locale};
    }

    /**
     * Trong trang xem thử của quản trị (xem SetLocale), bọc câu bằng ký tự vô hình để page-editor.js biết câu nào của ô nào:
     * U+E000, md5 của câu gốc, dữ liệu thay vào dạng JSON nếu có, U+E001, câu, U+E002.
     */
    public static function mark(string $key, string $text, array $replace): string
    {
        return "\u{E000}".md5($key).($replace ? json_encode($replace) : '')."\u{E001}{$text}\u{E002}";
    }

    public static function unmark(string $text): string
    {
        return preg_replace('/\x{E000}[^\x{E001}]*\x{E001}|[\x{E000}-\x{E002}]/u', '', $text);
    }

    /** Dấu chỉ được nằm trong chữ hiển thị: bỏ khỏi thuộc tính, tiêu đề tab, script và ô nhập. */
    public static function unmarkCode(string $html): string
    {
        return preg_replace_callback('~<(title|script|textarea|select)\b.*?</\1>|<[^>]*>~s', fn (array $code) => self::unmark($code[0]), $html);
    }

    /** @return array<string, array{label: string, preview: string, model: ?string, lists: list<string>, items: array<string, array{key: string, image: bool, uses: list<string>, shared: list<string>}>}> trang => mục theo md5 của câu gốc */
    public static function pages(): array
    {
        $pages = $usedIn = [];
        foreach (self::PAGES + self::PARTS as $page => $config) {
            [$label, $views, $preview] = $config;
            $source = implode("\n", array_map(fn (string $view) => file_get_contents(resource_path("views/{$view}.blade.php")), $views));
            preg_match_all("/\\b(?:blocks|categories)\\('([\\w-]+)'\\)/", $source, $lists);
            $pages[$page] = ['label' => $label, 'preview' => $preview, 'model' => $config[3] ?? null, 'lists' => array_values(array_unique($lists[1])), 'items' => self::scan($source)];
            foreach ($pages[$page]['items'] as $hash => $item) {
                $usedIn[$hash][$page] = $label;
            }
        }
        foreach ($pages as $page => $config) {
            foreach ($config['items'] as $hash => $item) {
                $pages[$page]['items'][$hash]['shared'] = array_values(array_diff_key($usedIn[$hash], [$page => true]));
            }
        }

        return $pages;
    }

    public static function page(string $page): array
    {
        return self::pages()[$page] ?? abort(404);
    }

    private static function scan(string $source): array
    {
        $items = [];
        preg_match_all("/(?<![\\w>:\$])(t|page_image)\\(\\s*'((?:[^'\\\\]|\\\\.)*)'/", $source, $calls, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
        foreach ($calls as [, [$function, $offset], [$literal]]) {
            $image = $function === 'page_image';
            $key = ($image ? self::IMAGE_PREFIX : '').preg_replace("/\\\\(['\\\\])/", '$1', $literal);
            $items[md5($key)] ??= ['key' => $key, 'image' => $image, 'uses' => []];
            $items[md5($key)]['uses'][] = self::useOf(substr($source, max(0, $offset - 100), min($offset, 100)));
        }

        return $items;
    }

    private static function useOf(string $before): string
    {
        foreach (self::HIDDEN_USES as $use => $pattern) {
            if (preg_match($pattern, $before)) {
                return $use;
            }
        }

        return 'text';
    }
}
