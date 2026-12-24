<?php

namespace App\Models\Concerns;

/** Nội dung có cột `{field}_en`; cột trống thì trang tiếng Anh dùng bản tiếng Việt. */
trait Translatable
{
    public function tr(string $field): mixed
    {
        $en = app()->getLocale() === 'en' ? $this->{$field.'_en'} : null;

        return filled($en) ? $en : $this->{$field};
    }

    /**
     * Các trường có chữ tiếng Việt (có dấu) mà chưa có bản English. "15+", "AO-MBBR" không tính vì để nguyên vẫn đọc được.
     * Nút "Việt + English" trong public/assets/admin.js đếm theo cùng quy tắc.
     *
     * @return list<string>
     */
    public function missingEnglish(): array
    {
        $fields = array_filter($this->getFillable(), fn (string $field) => in_array("{$field}_en", $this->getFillable(), true));

        return array_values(array_filter($fields, fn (string $field) => blank($this->{"{$field}_en"})
            && preg_match('/[À-ỹĐđ]/u', implode(' ', (array) $this->{$field})) === 1));
    }
}
