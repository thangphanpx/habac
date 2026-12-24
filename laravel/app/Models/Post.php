<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** Bài viết Tin tức – Kiến thức. Ngày đăng là created_at; bài có ngày mới nhất hiển thị trước, cùng ngày thì bài thêm sau đứng trước. */
#[Fillable(['slug', 'title', 'category', 'excerpt', 'body', 'published', 'title_en', 'excerpt_en', 'body_en', 'created_at'])]
class Post extends Model
{
    use Translatable;

    protected function casts(): array
    {
        return ['published' => 'boolean'];
    }

    public function scopeOrdered(Builder $query): Builder
    {
        // So theo ngày: lưu lại form đưa giờ về 00:00, không được làm đổi thứ tự các bài cùng ngày.
        return $query->orderByRaw('date(created_at) desc')->latest('id');
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('published', true)->ordered();
    }
}
