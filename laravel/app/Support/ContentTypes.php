<?php

namespace App\Support;

use App\Models\Block;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Models\Technology;
use Closure;

/**
 * Cấu hình danh sách và form quản trị cho từng loại nội dung.
 * list: mục nằm trong bảng `blocks` dùng chung, chỉ thao tác trên các dòng của danh sách đó. note: nơi nội dung hiển thị. one: tên gọi một mục, mặc định là title.
 * url, item_url: trang hiển thị danh sách và trang riêng của một mục. tabs: thẻ lọc ở danh sách (xem ContentController::tab).
 * used_by: model có cột category trỏ tới mục; mục đang được dùng thì không xóa được.
 * kind: text | textarea | lines (mỗi dòng một mục) | methods (mỗi dòng "Tên | Mô tả") | slug | number | date (bỏ trống là hôm nay) | checkbox | select | icon | image
 * options: mảng, hoặc hàm trả về mảng khi phải đọc database (danh sách loại được đọc lúc nạp route, khi chưa chắc có database).
 * optional: không bắt buộc. when: nhóm công trình dùng ô này (xem Project::FIELD_GROUPS).
 * Cột `*_en` là bản tiếng Anh; bỏ trống thì trang tiếng Anh dùng bản tiếng Việt.
 */
final class ContentTypes
{
    /** Icon hợp với nội dung; tên phải có trong icon() ở app/helpers.php. */
    private const ICONS = [
        'drop' => 'Giọt nước', 'factory' => 'Nhà máy', 'wind' => 'Gió', 'reuse' => 'Tuần hoàn', 'leaf' => 'Lá cây', 'flask' => 'Bình thí nghiệm',
        'file' => 'Hồ sơ', 'layers' => 'Lớp xếp chồng', 'hat' => 'Mũ bảo hộ', 'wrench' => 'Cờ lê', 'shield' => 'Khiên bảo vệ', 'award' => 'Huy chương', 'users' => 'Con người',
    ];

    /** @return list<string> */
    public static function slugs(): array
    {
        return array_keys(self::all());
    }

    /** @return array<string, array{title: string, note: string}> các danh sách nhỏ nằm trong bảng `blocks`; các loại còn lại có mục riêng trong menu */
    public static function lists(): array
    {
        return array_filter(self::all(), fn (array $config) => isset($config['list']));
    }

    public static function get(string $type): array
    {
        $config = self::all()[$type] ?? abort(404);
        foreach ($config['fields'] as $name => $field) {
            if (($field['options'] ?? null) instanceof Closure) {
                $config['fields'][$name]['options'] = $field['options']();
            }
        }

        return $config;
    }

    /** @return array<string, string> lựa chọn của ô select, bỏ tên nhóm (<optgroup>) */
    public static function labels(array $options): array
    {
        $labels = [];
        foreach ($options as $key => $text) {
            $labels += is_array($text) ? $text : [$key => $text];
        }

        return $labels;
    }

    /** @return array<string, string> kể cả mục đang ẩn, để sửa ảnh hoặc bài thuộc mục ẩn không làm đổi nhóm */
    private static function categories(string $list): array
    {
        return Block::where('list', $list)->ordered()->get()->mapWithKeys(fn (Block $block) => [$block->categoryKey() => $block->title])->all();
    }

    private static function all(): array
    {
        $common = [
            'position' => ['label' => 'Số thứ tự', 'kind' => 'number', 'hint' => 'Số nhỏ hiện trước. Dễ hơn: bấm “Sắp xếp” ở danh sách.'],
            'published' => ['label' => 'Hiện trên website', 'kind' => 'checkbox'],
        ];
        $slug = ['slug' => ['label' => 'Đường dẫn', 'kind' => 'slug']];
        $image = ['image' => ['label' => 'Ảnh', 'kind' => 'image']];
        $icon = ['icon' => ['label' => 'Biểu tượng', 'kind' => 'icon', 'options' => self::ICONS]];
        $lines = ['hint' => 'Mỗi dòng một mục.', 'en_hint' => 'Mỗi dòng một mục, cùng thứ tự với bản tiếng Việt.', 'rows' => 5];
        $list = fn (string $title, string $url, string $note, array $fields) => ['model' => Block::class, 'title' => $title, 'url' => $url, 'note' => $note, 'fields' => $fields + $common];

        $types = [
            'services' => ['model' => Service::class, 'title' => 'Dịch vụ', 'url' => '/dich-vu', 'item_url' => '/dich-vu/{slug}', 'note' => 'Hiện ở Trang chủ và trang Dịch vụ.', 'fields' => self::pair('title', 'Tên dịch vụ', 'text', ['max' => 150])
                + self::pair('subtitle', 'Dòng chữ nhỏ phía trên tên', 'text', ['max' => 150, 'optional' => true, 'hint' => 'Không có thì để trống.'])
                + self::pair('intro', 'Giới thiệu ngắn', 'textarea', ['hint' => 'Hiện trong thẻ dịch vụ ở Trang chủ và trang Dịch vụ.'])
                + self::pair('description', 'Mô tả chi tiết', 'textarea', ['hint' => 'Hiện ở trang riêng của dịch vụ này.', 'rows' => 4])
                + self::pair('scope', 'Phạm vi triển khai', 'lines', ['hint' => 'Mỗi dòng một mục. Trang chủ hiện 3 mục đầu.'] + $lines)
                // Hai địa chỉ của bản cũ được chuyển hướng trong routes/web.php nên trang dịch vụ dùng chúng sẽ không mở được.
                + ['slug' => $slug['slug'] + ['reserved' => ['xu-ly-nuoc-thai-sinh-hoat', 'xu-ly-nuoc-thai-cong-nghiep']]] + $image + $common],
            'products' => ['model' => Product::class, 'title' => 'Thiết bị', 'url' => '/thiet-bi', 'item_url' => '/thiet-bi/{slug}', 'note' => 'Hiện ở trang Thiết bị.', 'fields' => self::pair('title', 'Tên thiết bị', 'text', ['max' => 150])
                + self::pair('use_text', 'Công dụng ngắn', 'text', ['hint' => 'Dòng chữ nhỏ phía trên tên thiết bị.'])
                + self::pair('body', 'Mô tả', 'textarea', ['rows' => 4])
                + self::pair('criteria', 'Yêu cầu kỹ thuật cần có', 'lines', $lines)
                + $slug + $image + $common],
            'projects' => ['model' => Project::class, 'title' => 'Dự án', 'url' => '/du-an', 'tabs' => ['done' => 'Đã bàn giao', 'ongoing' => 'Đang triển khai', 'photo' => 'Ảnh công trình'], 'note' => 'Hiện ở Trang chủ và trang Dự án.', 'fields' => self::pair('title', 'Tên hạng mục', 'text', ['max' => 150, 'hint' => 'Ví dụ: Hệ thống xử lý nước thải sinh hoạt'])
                + self::pair('client', 'Chủ đầu tư', 'text', ['optional' => true])
                + self::pair('capacity', 'Công suất', 'text', ['optional' => true, 'hint' => 'Ví dụ: 250 m³/ngày đêm', 'en_hint' => 'Ví dụ: 250 m³/day'])
                + self::pair('technology', 'Công nghệ', 'text', ['optional' => true])
                + self::pair('standard', 'Quy chuẩn đầu ra', 'text', ['optional' => true])
                + self::pair('description', 'Mô tả ngắn', 'textarea', ['max' => 200, 'optional' => true, 'hint' => 'Công trình đã bàn giao: ghi phạm vi công việc. Ảnh công trình: ghi chú thích dưới ảnh.'])
                + ['category' => ['label' => 'Nhóm', 'kind' => 'select', 'options' => fn () => array_filter(Roles::PROJECT_CATEGORIES + ['Ảnh trong thư viện' => self::categories('photo-groups')]), 'manage' => ['photo-groups', 'Thêm hoặc sửa tên nhóm ảnh']]]
                + $image + $common],
            'posts' => ['model' => Post::class, 'title' => 'Tin tức', 'one' => 'bài viết', 'url' => '/tin-tuc', 'item_url' => '/tin-tuc/{slug}', 'note' => 'Hiện ở trang Tin tức, bài mới đăng trước. 3 bài mới nhất hiện ở Trang chủ.', 'fields' => self::pair('title', 'Tiêu đề', 'text')
                + self::pair('excerpt', 'Tóm tắt', 'textarea', ['max' => 300, 'hint' => 'Hiện ở danh sách tin, tối đa 300 chữ cái.'])
                + self::pair('body', 'Nội dung', 'textarea', ['max' => 20000, 'rows' => 14, 'tools' => true, 'hint' => 'Để trống một dòng giữa hai đoạn. Dòng bắt đầu bằng “## ” là tiêu đề mục, “- ” là gạch đầu dòng. Chữ nằm giữa hai cặp dấu ** được in đậm.'])
                + ['category' => ['label' => 'Chuyên mục', 'kind' => 'select', 'options' => fn () => self::categories('post-categories'), 'manage' => ['post-categories', 'Thêm hoặc sửa tên chuyên mục']],
                    'created_at' => ['label' => 'Ngày đăng', 'kind' => 'date', 'hint' => 'Bài mới hơn hiện trước.']]
                + $slug + ['published' => $common['published']]],
            'technologies' => ['model' => Technology::class, 'title' => 'Công nghệ xử lý', 'url' => '/cong-nghe', 'item_url' => '/cong-nghe#{slug}', 'note' => 'Hiện ở Trang chủ, trang Công nghệ xử lý và cuối trang.', 'fields' => self::pair('title', 'Tên công nghệ', 'text')
                + self::pair('summary', 'Mô tả ngắn', 'textarea')
                + self::pair('chips', 'Nhãn công nghệ', 'lines', ['hint' => 'Mỗi dòng một nhãn ngắn. Ví dụ: AO-MBBR. Hiện ở Trang chủ.', 'rows' => 4] + $lines)
                + self::pair('sources', 'Áp dụng cho', 'lines', ['hint' => 'Mỗi dòng một nguồn thải. Ví dụ: Nước thải bệnh viện'] + $lines)
                + self::pair('methods', 'Phương pháp xử lý', 'methods', ['hint' => 'Mỗi dòng một phương pháp: tên, dấu gạch đứng, rồi mô tả. Ví dụ: SBR | Xử lý sinh học theo mẻ', 'en_hint' => 'Cùng thứ tự với bản tiếng Việt.', 'rows' => 6])
                + $slug + $icon + $common],
            'highlights' => $list('Điểm nổi bật', '/', 'Hiện ở đầu Trang chủ.', self::pair('title', 'Nội dung', 'text')),
            'stats' => $list('Số liệu nổi bật', '/', 'Hiện ở Trang chủ.',
                self::pair('title', 'Con số', 'text', ['max' => 30, 'hint' => 'Ví dụ: 15+ hoặc 100%'])
                + self::pair('subtitle', 'Đơn vị', 'text', ['max' => 30, 'optional' => true, 'hint' => 'Ví dụ: m³/ngày đêm. Không có thì để trống.', 'en_hint' => 'Ví dụ: m³/day'])
                + self::pair('text', 'Mô tả', 'textarea', ['max' => 300])),
            'pillars' => $list('Tiêu chí làm việc', '/gioi-thieu', 'Hiện ở Trang chủ và trang Giới thiệu.',
                self::pair('title', 'Tên tiêu chí', 'text') + self::pair('text', 'Mô tả', 'textarea', ['max' => 500]) + $icon),
            'clients' => $list('Khách hàng đã đồng hành', '/', 'Hiện ở Trang chủ.', self::pair('title', 'Tên khách hàng', 'text')),
            'fields' => $list('Lĩnh vực hoạt động', '/gioi-thieu', 'Hiện ở trang Giới thiệu.',
                self::pair('title', 'Tên lĩnh vực', 'text') + self::pair('lines', 'Các hạng mục', 'lines', $lines) + $icon),
            'figures' => $list('Nhân sự', '/gioi-thieu#nang-luc', 'Hiện ở phần Năng lực của Trang chủ và trang Giới thiệu.',
                self::pair('title', 'Số lượng', 'text', ['max' => 30, 'hint' => 'Ví dụ: 05']) + self::pair('text', 'Mô tả', 'text', ['hint' => 'Ví dụ: Trình độ đại học'])),
            'equipment' => $list('Thiết bị phân tích', '/gioi-thieu#nang-luc', 'Hiện ở phần Năng lực của Trang chủ và trang Giới thiệu.', self::pair('title', 'Tên thiết bị', 'text')),
            'legal' => $list('Hồ sơ pháp lý', '/gioi-thieu#nang-luc', 'Hiện ở phần Năng lực của Trang chủ và trang Giới thiệu.',
                self::pair('title', 'Tên giấy tờ', 'text')
                + self::pair('text', 'Thông tin', 'textarea', ['max' => 500, 'hint' => 'Viết :tax_code ở chỗ cần hiện mã số thuế, số được lấy từ Thông tin công ty. Khi công ty chưa nhập mã số thuế, giấy tờ này tự ẩn.'])),
            'steps' => $list('Quy trình làm việc', '/dich-vu', 'Hiện ở Trang chủ, Giới thiệu, Dịch vụ và Công nghệ xử lý.',
                self::pair('title', 'Tên bước', 'text') + self::pair('text', 'Mô tả', 'textarea', ['max' => 500])),
            'faq' => $list('Câu hỏi thường gặp', '/dich-vu', 'Hiện ở trang Dịch vụ.', self::pair('title', 'Câu hỏi', 'text') + self::pair('text', 'Trả lời', 'textarea', ['rows' => 4])),
            // inquiries.topic là varchar(60).
            'topics' => $list('Nhu cầu tư vấn', '/lien-he', 'Các lựa chọn ở ô “Nhu cầu” trong form liên hệ. Yêu cầu của khách luôn lưu tên tiếng Việt.', self::pair('title', 'Tên nhu cầu', 'text', ['max' => 60])),
            'photo-groups' => ['used_by' => [Project::class, 'Chưa xóa được nhóm “:title” vì còn :count ảnh thuộc nhóm này. Hãy mở Dự án, chuyển các ảnh đó sang nhóm khác rồi xóa lại.']]
                + $list('Nhóm ảnh công trình', '/du-an', 'Nút lọc ảnh ở trang Dự án. Khi ẩn một nhóm, ảnh của nhóm đó vẫn hiện trong “Tất cả”.', self::pair('title', 'Tên nhóm', 'text', ['max' => 60])),
            'post-categories' => ['used_by' => [Post::class, 'Chưa xóa được chuyên mục “:title” vì còn :count bài viết thuộc chuyên mục này. Hãy mở Tin tức, chuyển các bài đó sang chuyên mục khác rồi xóa lại.']]
                + $list('Chuyên mục tin tức', '/tin-tuc', 'Nhãn phía trên tiêu đề bài viết. Khi ẩn một chuyên mục, bài thuộc chuyên mục đó vẫn hiện nhưng không có nhãn.', self::pair('title', 'Tên chuyên mục', 'text', ['max' => 60])),
        ];

        // Khóa trong URL quản trị cũng là giá trị cột `list`.
        foreach ($types as $type => $config) {
            if ($config['model'] === Block::class) {
                $types[$type]['list'] = $type;
            }
        }
        foreach (Project::FIELD_GROUPS as $name => $groups) {
            $types['projects']['fields'][$name]['when'] = $groups;
        }

        return $types;
    }

    /** Một trường và bản tiếng Anh không bắt buộc của nó. */
    private static function pair(string $name, string $label, string $kind, array $options = []): array
    {
        $options += match ($kind) {
            'text' => ['max' => 200],
            'textarea' => ['max' => 2000],
            'lines', 'methods' => ['max' => 6000, 'optional' => true],
        };

        return [
            $name => ['label' => $label, 'kind' => $kind] + $options,
            // Câu tiếng Anh thường dài hơn; mọi cột chữ ngắn *_en đều chứa được 200 ký tự.
            "{$name}_en" => ['label' => "{$label} (English)", 'kind' => $kind, 'optional' => true] + ($kind === 'text' ? ['max' => 200] : []) + $options,
        ];
    }
}
