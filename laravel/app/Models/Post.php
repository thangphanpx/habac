<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** Bài viết Tin tức – Kiến thức. Bài mới nhất hiển thị trước. */
#[Fillable(['slug', 'title', 'category', 'excerpt', 'body', 'published'])]
class Post extends Model
{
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
