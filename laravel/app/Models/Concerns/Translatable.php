<?php

namespace App\Models\Concerns;

/** Đọc cột `{field}_en` khi trang đang ở tiếng Anh; cột trống thì dùng bản tiếng Việt. */
trait Translatable
{
    public function tr(string $field): mixed
    {
        $en = app()->getLocale() === 'en' ? $this->{$field.'_en'} : null;

        return filled($en) ? $en : $this->{$field};
    }
}
