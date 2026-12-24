<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Block;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Technology;
use App\Models\Text;
use App\Support\ContentTypes;
use App\Support\ImageUpload;
use App\Support\PageTexts;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Sửa chữ và ảnh cố định của từng trang (xem App\Support\PageTexts). */
class PageController extends Controller
{
    public const MAX_LENGTH = 1000;

    /** Nội dung có bảng riêng: tên bảng (cũng là khóa trong URL quản trị) => [tên trong menu, model]. */
    private const CONTENT = [
        'services' => ['Dịch vụ', Service::class], 'products' => ['Thiết bị', Product::class], 'technologies' => ['Công nghệ xử lý', Technology::class],
        'projects' => ['Dự án', Project::class], 'posts' => ['Tin tức', Post::class],
    ];

    public function index(): View
    {
        return view('admin.pages.index', [
            'pages' => PageTexts::pages(), 'lists' => array_column(ContentTypes::lists(), 'title', 'list'),
            'edited' => Text::pluck('hash', 'hash')->all(),
        ]);
    }

    public function edit(Request $request, string $page): View
    {
        $pages = PageTexts::pages();
        $config = $pages[$page] ?? abort(404);
        $saved = Text::whereIn('hash', array_keys($config['items']))->get()->keyBy('hash');
        [$visible, $hidden] = collect($config['items'])
            ->map(fn (array $item, string $hash) => $item + ['row' => $saved->get($hash), 'en' => $this->originalEnglish($item['key'])])
            ->partition(fn (array $item) => $item['image'] || in_array('text', $item['uses'], true));

        return view('admin.pages.form', [
            'page' => $page, 'label' => $config['label'], 'visible' => $visible, 'hidden' => $hidden, 'maxLength' => self::MAX_LENGTH,
            'previews' => $this->previews($config), 'sources' => $this->sources($page, $pages, $request->user()->hasPermission('settings')),
        ]);
    }

    public function update(Request $request, string $page): RedirectResponse
    {
        $items = PageTexts::page($page)['items'];
        $rule = ['nullable', 'string', 'max:'.self::MAX_LENGTH];
        $input = $request->validate(
            [
                'texts' => ['array'], 'texts.*' => ['array'], 'texts.*.vi' => $rule, 'texts.*.en' => $rule,
                'images' => ['array'], 'images.*' => ImageUpload::RULES,
                'reset_images' => ['array'], 'reset_images.*' => ['string'],
            ],
            ImageUpload::messages('images.*'),
            ['texts' => 'Nội dung', 'texts.*.vi' => 'Bản tiếng Việt', 'texts.*.en' => 'Bản English', 'images' => 'Ảnh', 'images.*' => 'Ảnh', 'reset_images' => 'Ảnh gốc'],
        );
        $texts = $input['texts'] ?? [];

        $saved = Text::whereIn('hash', array_keys($items))->get()->keyBy('hash');
        $changed = $restored = $outdated = [];
        foreach ($items as $hash => $item) {
            if ($item['image']) {
                if (isset($input['images'][$hash])) {
                    $changed[] = ['hash' => $hash, 'key' => $item['key'], 'vi' => ImageUpload::store($input['images'][$hash]), 'en' => null];
                } elseif (in_array($hash, $input['reset_images'] ?? [], true)) {
                    $restored[] = $hash;
                }

                continue;
            }
            // Mục không được gửi lên thì giữ nguyên, không coi là xóa trắng.
            if (! isset($texts[$hash])) {
                continue;
            }
            $vi = $this->unlessOriginal($texts[$hash]['vi'] ?? null, $item['key']);
            $en = $this->unlessOriginal($texts[$hash]['en'] ?? null, $this->originalEnglish($item['key']));
            if ($vi === null && $en === null) {
                $restored[] = $hash;

                continue;
            }
            $changed[] = ['hash' => $hash, 'key' => $item['key'], 'vi' => $vi, 'en' => $en];
            $viChanged = $vi !== $saved->get($hash)?->vi;
            $enChanged = $en !== $saved->get($hash)?->en;
            if ($viChanged && ! $enChanged) {
                $outdated[$hash] = 'English';
            } elseif ($enChanged && ! $viChanged && $vi === null) {
                // Tiếng Việt đã sửa từ trước thì đây là lúc bổ sung bản English, không cần nhắc ngược lại.
                $outdated[$hash] = 'tiếng Việt';
            }
        }
        Text::upsert($changed, ['hash'], ['vi', 'en']);
        Text::whereIn('hash', $restored)->delete();

        return redirect("/admin/pages/{$page}")->with('status', 'Đã lưu. Website cập nhật ngay.')->with('outdated', $outdated);
    }

    /** @return array<string, array{path: string, source: array<string, string>}> kiểu trang => địa chỉ và nơi sửa nội dung riêng của trang đó */
    private function previews(array $config): array
    {
        $previews = ['Trang danh sách' => ['path' => $config['preview'], 'source' => []]];
        if ($record = $config['model'] ? $config['model']::visible()->first() : null) {
            $type = $record->getTable();
            $previews['Trang chi tiết'] = ['path' => "{$config['preview']}/{$record->slug}", 'source' => [self::CONTENT[$type][0] => "/admin/{$type}/{$record->id}/edit"]];
        }

        return $previews;
    }

    /**
     * Nơi sửa những chữ, ảnh không phải câu của trang này, để trình sửa chỉ đường khi bấm vào.
     *
     * @return array{phrases: object, items: object} mỗi loại: md5 của câu, hoặc văn bản đang hiện => [tên phần => link, null nếu không có quyền]
     */
    private function sources(string $page, array $pages, bool $canEditSettings): array
    {
        $phrases = $items = [];
        foreach ($pages as $other => $config) {
            foreach (array_diff_key($config['items'], $pages[$page]['items']) as $hash => $item) {
                $phrases[$hash] ??= [$config['label'] => "/admin/pages/{$other}#cau-{$hash}"];
            }
        }

        $settings = Setting::values();
        $add = function (mixed $value, string $label, ?string $url, ?string $list) use (&$items, $settings) {
            foreach (Arr::wrap($value) as $line) {
                // Phương pháp xử lý lưu dạng "Tên | Mô tả" nhưng hiện thành hai phần.
                foreach (explode('|', strtr($line, [':tax_code' => $settings['tax_code']])) as $text) {
                    if (($text = Str::squish($text)) === '') {
                        continue;
                    }
                    // Nhiều mục cùng danh sách có chữ hoặc ảnh giống nhau: dẫn tới danh sách.
                    $items[$text][$label] = ($items[$text][$label] ?? $url) === $url ? $url : $list;
                }
            }
        };
        $lists = array_column(ContentTypes::lists(), 'title', 'list');
        $records = collect(self::CONTENT)->flatMap(fn (array $content) => $content[1]::visible()->get())->concat(Block::visible()->whereIn('list', array_keys($lists))->get());
        foreach ($records as $record) {
            $type = $record->list ?? $record->getTable();
            $label = $lists[$type] ?? self::CONTENT[$type][0];
            // Bài viết chỉ hiện nội dung ở trang chi tiết, trang đó đã có link riêng (previews).
            $values = Arr::except($record->only($record->getFillable()), ['list', 'slug', 'icon', 'category', 'position', 'published', 'created_at', ...($record instanceof Post ? ['body', 'body_en'] : [])]);
            foreach (array_filter($values) as $value) {
                $add($value, $label, "/admin/{$type}/{$record->id}/edit", "/admin/{$type}");
            }
        }
        $settingsUrl = $canEditSettings ? '/admin/settings' : null;
        foreach (array_filter($settings) as $value) {
            $add($value, 'Thông tin công ty', $settingsUrl, $settingsUrl);
        }

        return ['phrases' => (object) $phrases, 'items' => (object) $items];
    }

    private function originalEnglish(string $key): string
    {
        return trans()->get($key, [], 'en');
    }

    private function unlessOriginal(?string $value, string $original): ?string
    {
        // Ký tự đánh dấu của trang xem thử không được lọt vào chữ đã lưu.
        $value = trim(PageTexts::unmark((string) $value));

        return in_array($value, ['', trim($original)], true) ? null : $value;
    }
}
