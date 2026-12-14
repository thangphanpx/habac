<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ContentTypes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** CRUD dùng chung cho dịch vụ, thiết bị, dự án, bài viết (cấu hình ở App\Support\ContentTypes). */
class ContentController extends Controller
{
    public function index(string $type): View
    {
        $config = ContentTypes::get($type);

        return view('admin.content.index', ['type' => $type, 'config' => $config, 'rows' => $config['model']::ordered()->get()]);
    }

    public function create(string $type): View
    {
        return view('admin.content.form', ['type' => $type, 'config' => ContentTypes::get($type), 'row' => null]);
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $config = ContentTypes::get($type);
        $config['model']::create($this->validated($request, $config, null));

        return redirect("/admin/{$type}")->with('status', 'Đã thêm mục mới.');
    }

    public function edit(string $type, int $id): View
    {
        $config = ContentTypes::get($type);

        return view('admin.content.form', ['type' => $type, 'config' => $config, 'row' => $config['model']::findOrFail($id)]);
    }

    public function update(Request $request, string $type, int $id): RedirectResponse
    {
        $config = ContentTypes::get($type);
        $row = $config['model']::findOrFail($id);
        $row->update($this->validated($request, $config, $row));

        return redirect("/admin/{$type}")->with('status', 'Đã lưu thay đổi.');
    }

    public function destroy(string $type, int $id): RedirectResponse
    {
        ContentTypes::get($type)['model']::findOrFail($id)->delete();

        return redirect("/admin/{$type}")->with('status', 'Đã xóa.');
    }

    private function validated(Request $request, array $config, ?Model $row): array
    {
        $table = (new $config['model'])->getTable();
        $rules = [];
        foreach ($config['fields'] as $name => $field) {
            $rules[$name] = match ($field['kind']) {
                'text' => [($field['optional'] ?? false) ? 'nullable' : 'required', 'string', 'max:200'],
                'slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/', Rule::unique($table, 'slug')->ignore($row?->getKey())],
                'textarea' => [($field['optional'] ?? false) ? 'nullable' : 'required', 'string', 'max:'.($field['max'] ?? 2000)],
                'lines' => ['nullable', 'string', 'max:6000'],
                'number' => ['required', 'integer', 'min:0', 'max:9999'],
                'checkbox' => ['nullable', 'boolean'],
                'select' => ['required', Rule::in(array_keys($field['options']))],
                // Chỉ nhận đường dẫn ảnh nội bộ để không chèn được URL ngoài hoặc javascript:
                'image' => ['nullable', 'required_without:image_file', 'string', 'regex:#^/(assets/images|uploads)/[\w.-]+$#'],
            };
        }
        // `image` kiểm tra nội dung file (không tin tên/đuôi file) và không nhận SVG.
        $rules['image_file'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'];

        $data = $request->validate($rules);
        foreach ($config['fields'] as $name => $field) {
            $data[$name] = match ($field['kind']) {
                'lines' => array_values(array_filter(array_map('trim', preg_split('/\R/', $data[$name] ?? '')))),
                'checkbox' => $request->boolean($name),
                'text' => $data[$name] ?? '',
                default => $data[$name] ?? null,
            };
        }
        if ($request->hasFile('image_file')) {
            $data['image'] = $this->storeImage($request->file('image_file'));
        }
        unset($data['image_file']);

        return $data;
    }

    private function storeImage(UploadedFile $file): string
    {
        // Tên ngẫu nhiên + đuôi suy ra từ nội dung file.
        $name = Str::uuid().'.'.$file->extension();
        $file->move(public_path('uploads'), $name);

        return "/uploads/{$name}";
    }
}
