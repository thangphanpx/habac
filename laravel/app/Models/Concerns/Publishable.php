<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/** Nội dung có cờ hiển thị và thứ tự sắp xếp. */
trait Publishable
{
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('position')->orderBy('id');
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('published', true)->orderBy('position')->orderBy('id');
    }
}
