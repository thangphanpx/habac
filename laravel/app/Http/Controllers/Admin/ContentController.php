<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Support\ContentTypes;
use App\Support\ImageUpload;
use App\Support\Roles;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** CRUD dùng chung cho dịch vụ, thiết bị, dự án, bài viết và các danh sách trên trang (cấu hình ở App\Support\ContentTypes). */
class ContentController extends Controller
{
    public function index(string $type): View
    {
        $config = ContentTypes::get($type);
        $groups = ContentTypes::labels($config['fields']['category']['options'] ?? []);
        $rows = $this->query($config)->ordered()->get();
        $counts = $rows->countBy($this->tab(...));

        return view('admin.content.index', [
            'type' => $type, 'config' => $config, 'rows' => $rows, 'groups' => $groups, 'tab' => $this->tab(...),
            'tabs' => array_map(fn (string|int $key, string $label) => [$key, $label, $counts[$key] ?? 0], array_keys($config['tabs'] ?? $groups), $config['tabs'] ?? $groups),
        ]);
    }

    public function create(Request $request, string $type): View
    {
        $config = ContentTypes::get($type);
        $groups = ContentTypes::labels($config['fields']['category']['options'] ?? []);
        $tab = is_string($request->query('nhom')) ? $request->query('nhom') : '';
        // Thẻ "Ảnh công trình" gộp mọi nhóm ảnh: chọn sẵn nhóm ảnh đầu tiên.
        $group = $tab === 'photo' ? array_key_first(array_diff_key($groups, Roles::PROJECT_CATEGORIES)) : $tab;

        return $this->form($type, $config, null, isset($groups[$group]) ? $tab : '', $group);
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $config = ContentTypes::get($type);
        $row = $this->query($config)->create($this->validated($request, $config, null));

        return $this->saved($type, $config, $row, 'Đã thêm');
    }

    public function edit(string $type, int $id): View
    {
        $config = ContentTypes::get($type);
        $row = $this->query($config)->findOrFail($id);

        return $this->form($type, $config, $row, $this->tab($row), $row->category);
    }

    public function update(Request $request, string $type, int $id): RedirectResponse
    {
        $config = ContentTypes::get($type);
        $row = $this->query($config)->findOrFail($id);
        $row->update($this->validated($request, $config, $row));

        return $this->saved($type, $config, $row, 'Đã lưu');
    }

    public function destroy(string $type, int $id): RedirectResponse
    {
        $config = ContentTypes::get($type);
        $row = $this->query($config)->findOrFail($id);
        [$user, $message] = $config['used_by'] ?? [null, ''];
        if ($used = $user ? $user::where('category', $row->categoryKey())->count() : 0) {
            return redirect("/admin/{$type}")->withErrors(strtr($message, [':title' => $row->title, ':count' => $used]));
        }
        $row->delete();

        return redirect($this->listUrl($type, $this->tab($row)))->with('status', "Đã xóa “{$row->title}”.");
    }

    /** Lưu thứ tự mới. `ids` có thể chỉ là một phần của danh sách (một thẻ): các mục khác giữ nguyên chỗ. `move` dùng khi không có JavaScript. */
    public function order(Request $request, string $type): Response|RedirectResponse
    {
        $config = ContentTypes::get($type);
        abort_unless(isset($config['fields']['position']), 404);

        DB::transaction(function () use ($request, $config) {
            $all = $this->query($config)->ordered()->lockForUpdate()->pluck('id')->all();
            $data = $request->validate([
                'ids' => ['required', 'array'],
                'ids.*' => ['integer', 'distinct', Rule::in($all)],
                'move' => ['nullable', 'string', 'regex:/^\d+:(up|down)$/'],
            ], attributes: ['ids' => 'Danh sách', 'ids.*' => 'Mục cần sắp xếp', 'move' => 'Hướng di chuyển']);

            $ids = array_values(array_map(intval(...), $data['ids']));
            if (isset($data['move'])) {
                [$id, $direction] = explode(':', $data['move']);
                $from = array_search((int) $id, $ids, true);
                $to = $from + ($direction === 'up' ? -1 : 1);
                if ($from !== false && isset($ids[$to])) {
                    [$ids[$from], $ids[$to]] = [$ids[$to], $ids[$from]];
                }
            }
            foreach (array_keys(array_intersect($all, $ids)) as $i => $slot) {
                $all[$slot] = $ids[$i];
            }
            $cases = implode(' ', array_map(fn (int $id, int $position) => sprintf('when %d then %d', $id, $position), $all, array_keys($all)));
            $this->query($config)->whereKey($all)->update(['position' => DB::raw("case id {$cases} end")]);
        });

        return $request->expectsJson() ? response()->noContent() : back()->with('status', 'Đã lưu thứ tự.');
    }

    /** Công tắc hiện, ẩn ở danh sách. */
    public function publish(Request $request, string $type, int $id): Response|RedirectResponse
    {
        $row = $this->query(ContentTypes::get($type))->findOrFail($id);
        $request->validate(['published' => ['required', 'boolean']]);
        $row->update(['published' => $request->boolean('published')]);

        return $request->expectsJson() ? response()->noContent() : back()->with('status', $row->published ? 'Đã hiện trên website.' : 'Đã ẩn khỏi website.');
    }

    private function form(string $type, array $config, ?Model $row, string $tab, string|int|null $group): View
    {
        return view('admin.content.form', [
            'type' => $type, 'config' => $config, 'row' => $row, 'tab' => $tab, 'group' => $group,
            'back' => $this->listUrl($type, $tab, $row),
            'viewUrl' => $row ? $this->viewUrl($config, $row) : null,
            'position' => $row?->position ?? $this->nextPosition($config),
            'today' => $this->today(),
        ]);
    }

    private function saved(string $type, array $config, Model $row, string $done): RedirectResponse
    {
        return redirect($this->listUrl($type, $this->tab($row), $row))
            ->with('status', "{$done} “{$row->title}”.".($row->published ? '' : ' Mục này đang ẩn trên website.'))
            ->with('view_url', $this->viewUrl($config, $row));
    }

    /** Thẻ lọc chứa mục này ở danh sách; trống với loại không chia nhóm. */
    private function tab(Model $row): string
    {
        return $row instanceof Project ? $row->group() : (string) $row->category;
    }

    /** Danh sách mở đúng thẻ và đứng ở đúng dòng của mục. */
    private function listUrl(string $type, string $tab, ?Model $row = null): string
    {
        return "/admin/{$type}".($tab === '' ? '' : '?nhom='.urlencode($tab)).($row ? "#muc-{$row->id}" : '');
    }

    /** Nơi xem mục này trên website; mục đang ẩn thì không có. */
    private function viewUrl(array $config, Model $row): ?string
    {
        return $row->published ? strtr($config['item_url'] ?? $config['url'], ['{slug}' => $row->slug ?? '']) : null;
    }

    /** Mục mới mặc định nằm cuối danh sách. */
    private function nextPosition(array $config): int
    {
        return isset($config['fields']['position']) ? $this->query($config)->max('position') + 1 : 0;
    }

    /** Đường dẫn tạo từ tên, thêm số nếu đã có mục khác dùng. */
    private function newSlug(array $config, string $title): string
    {
        $base = rtrim(substr(Str::slug($title), 0, 110), '-') ?: 'muc';
        $taken = [...$config['model']::where('slug', 'like', "{$base}%")->pluck('slug'), ...$config['fields']['slug']['reserved'] ?? []];
        $slug = $base;
        for ($number = 2; in_array($slug, $taken, true); $number++) {
            $slug = "{$base}-{$number}";
        }

        return $slug;
    }

    private function today(): string
    {
        return now('Asia/Ho_Chi_Minh')->toDateString();
    }

    /** Các danh sách dùng chung bảng `blocks`: vừa lọc theo danh sách, vừa gán cột `list` khi thêm mới. */
    private function query(array $config): Builder
    {
        return $config['model']::query()->withAttributes(isset($config['list']) ? ['list' => $config['list']] : []);
    }

    private function validated(Request $request, array $config, ?Model $row): array
    {
        $table = (new $config['model'])->getTable();
        $rules = $messages = [];
        foreach ($config['fields'] as $name => $field) {
            $text = [($field['optional'] ?? false) ? 'nullable' : 'required', 'string', 'max:'.($field['max'] ?? 0)];
            $rules[$name] = match ($field['kind']) {
                'text', 'textarea', 'lines' => $text,
                'methods' => [...$text, 'not_regex:/^\h*\|/m'],
                'slug' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/', Rule::notIn($field['reserved'] ?? []), Rule::unique($table, 'slug')->ignore($row?->getKey())],
                'number' => ['nullable', 'integer', 'min:0', 'max:9999'],
                'date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:2000-01-01', 'before_or_equal:'.$this->today()],
                'checkbox' => ['nullable', 'boolean'],
                'select', 'icon' => ['required', Rule::in(array_keys(ContentTypes::labels($field['options'])))],
                // Chỉ nhận đường dẫn ảnh nội bộ để không chèn được URL ngoài hoặc javascript:
                // Công trình đang triển khai không hiện ảnh trên website nên không bắt buộc.
                'image' => [Rule::requiredIf(! $request->hasFile('image_file') && $request->input('category') !== 'ongoing'), 'nullable', 'string', 'regex:#^/(assets/images|uploads)/[\w.-]+$#'],
            };
            $verb = in_array($field['kind'], ['select', 'icon', 'image'], true) ? 'chọn' : 'nhập';
            $messages["{$name}.required"] = "Hãy {$verb} ".mb_lcfirst($field['label']).'.';
        }
        $rules['image_file'] = ['nullable', ...ImageUpload::RULES];
        $messages += [
            'slug.regex' => 'Đường dẫn chỉ gồm chữ thường không dấu, số và dấu gạch ngang. Ví dụ: xu-ly-nuoc-thai',
            'slug.unique' => 'Đường dẫn này đã dùng cho mục khác.',
            'slug.not_in' => 'Đường dẫn này đã dùng cho trang khác.',
            'methods.not_regex' => 'Có phương pháp chưa ghi tên.',
            'methods_en.not_regex' => 'Có phương pháp English chưa ghi tên.',
            ...ImageUpload::messages('image_file'),
        ];

        $data = Validator::make($request->all(), $rules, $messages, array_map(fn (array $field) => $field['label'], $config['fields']))
            ->after(function ($validator) use ($request) {
                // Trình duyệt không giữ file khi form quay lại, phải nhắc để người dùng không tưởng ảnh đã lưu.
                if ($request->hasFile('image_file') && $validator->errors()->isNotEmpty() && ! $validator->errors()->has('image_file')) {
                    $validator->errors()->add('image_file', 'Ảnh vừa chọn chưa được lưu. Hãy chọn lại ảnh.');
                }
            })->validate();
        foreach ($config['fields'] as $name => $field) {
            $data[$name] = match ($field['kind']) {
                'lines', 'methods' => array_values(array_filter(array_map('trim', preg_split('/\R/', $data[$name] ?? '')))),
                'checkbox' => $request->boolean($name),
                'text', 'textarea' => $data[$name] ?? '',
                'date' => $data[$name] ?? $row?->{$name} ?? $this->today(),
                'number' => $data[$name] ?? $row?->{$name} ?? $this->nextPosition($config),
                'slug' => $data[$name] ?? $row?->{$name} ?? $this->newSlug($config, $data['title']),
                'image' => $data[$name] ?? $row?->{$name} ?? asset_image('construction'),
                default => $data[$name] ?? null,
            };
        }
        if ($request->hasFile('image_file')) {
            $data['image'] = ImageUpload::store($request->file('image_file'));
        }
        unset($data['image_file']);

        return $data;
    }
}
