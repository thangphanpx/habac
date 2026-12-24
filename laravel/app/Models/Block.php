<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/** Một mục trong danh sách hiển thị trên trang (số liệu, tiêu chí, quy trình, hỏi đáp…); cột `list` cho biết danh sách nào. */
#[Fillable(['list', 'icon', 'title', 'title_en', 'subtitle', 'subtitle_en', 'text', 'text_en', 'lines', 'lines_en', 'position', 'published'])]
class Block extends Model
{
    use Publishable, Translatable;

    protected function casts(): array
    {
        return ['lines' => 'array', 'lines_en' => 'array', 'published' => 'boolean'];
    }

    /** Giá trị cột category của ảnh, bài viết thuộc nhóm này; không đổi khi đổi tên. Nhóm có sẵn dùng `code`, nhóm thêm sau dùng id. */
    public function categoryKey(): string
    {
        return $this->code ?? (string) $this->id;
    }
}
