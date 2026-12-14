<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** Bài viết Tin tức – Kiến thức. Bài mới nhất hiển thị trước. */
#[Fillable(['slug', 'title', 'category', 'excerpt', 'body', 'published', 'title_en', 'excerpt_en', 'body_en'])]
class Post extends Model
{
    use Translatable;

    protected function casts(): array
    {
        return ['published' => 'boolean'];
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->latest('id');
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('published', true)->latest('id');
    }
}
