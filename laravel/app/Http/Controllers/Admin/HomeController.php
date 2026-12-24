<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Block;
use App\Models\Inquiry;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Models\Technology;
use App\Support\ContentTypes;
use App\Support\Roles;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/** Trang tổng quan: việc cần làm và lối tắt, theo quyền của người đang đăng nhập. */
class HomeController extends Controller
{
    private const NEW_INQUIRIES = 5;

    private const LATEST_CONTENT = 3;

    public function __invoke(Request $request): View
    {
        $data = [];
        if ($request->user()->can('inquiries')) {
            $new = Inquiry::where('status', 'new');
            $data += ['newCount' => $new->count(), 'inquiries' => $new->latest()->latest('id')->limit(self::NEW_INQUIRIES)->get()];
        }
        if ($request->user()->can('content')) {
            $groups = $this->contentGroups();
            $data += [
                // Mục đang ẩn không ai đọc nên chưa cần bản English.
                'untranslated' => $this->only($groups, fn ($row) => $row->published && $row->missingEnglish()),
                'hidden' => $this->only($groups, fn ($row) => ! $row->published),
                'latest' => [
                    'projects' => ['Dự án, ảnh mới thêm', $groups['projects'][2]->merge($groups['photos'][2])->sortByDesc('id')->take(self::LATEST_CONTENT)],
                    'posts' => ['Tin tức mới nhất', $groups['posts'][2]->take(self::LATEST_CONTENT)],
                ],
            ];
        }

        return view('admin.overview', $data);
    }

    /** @return array<string, array{string, string, Collection}> tên gọi, địa chỉ danh sách sau /admin/, các mục */
    private function contentGroups(): array
    {
        [$projects, $photos] = Project::ordered()->get()->partition(fn (Project $project) => isset(Roles::PROJECT_CATEGORIES[$project->category]));
        $groups = [
            'projects' => ['dự án', 'projects', $projects],
            'photos' => ['ảnh công trình', 'projects?nhom=photo', $photos],
            'posts' => ['bài tin tức', 'posts', Post::ordered()->get()],
            'services' => ['dịch vụ', 'services', Service::ordered()->get()],
            'products' => ['thiết bị', 'products', Product::ordered()->get()],
            'technologies' => ['công nghệ xử lý', 'technologies', Technology::ordered()->get()],
        ];
        $blocks = Block::ordered()->get()->groupBy('list');
        foreach (ContentTypes::lists() as $list => $config) {
            $groups[$list] = ["mục “{$config['title']}”", $list, $blocks->get($list, collect())];
        }

        return $groups;
    }

    /** Các nhóm có mục thỏa điều kiện. Chỉ một mục thì link mở thẳng form sửa, nhiều mục thì mở danh sách. */
    private function only(array $groups, callable $filter): Collection
    {
        return collect($groups)->map(function (array $group) use ($filter) {
            [$noun, $path, $rows] = $group;
            $rows = $rows->filter($filter);
            $only = $rows->count() === 1 ? $rows->first() : null;

            return [
                'count' => $rows->count(),
                'text' => "{$rows->count()} {$noun}",
                'title' => $only?->title,
                'url' => '/admin/'.($only ? strtok($path, '?')."/{$only->id}/edit" : $path),
            ];
        })->where('count', '>', 0);
    }
}
