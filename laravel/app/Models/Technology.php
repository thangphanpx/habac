<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/** Một nhóm công nghệ xử lý: thẻ tóm tắt ở trang chủ và phần chi tiết ở /cong-nghe. */
#[Fillable(['slug', 'icon', 'title', 'title_en', 'summary', 'summary_en', 'chips', 'chips_en', 'sources', 'sources_en', 'methods', 'methods_en', 'position', 'published'])]
class Technology extends Model
{
    use Publishable, Translatable;

    protected function casts(): array
    {
        return array_fill_keys(['chips', 'chips_en', 'sources', 'sources_en', 'methods', 'methods_en'], 'array') + ['published' => 'boolean'];
    }

    /**
     * Phương pháp xử lý lưu mỗi dòng dạng "Tên | Mô tả"; dòng không có tên bị bỏ qua.
     *
     * @return list<array{string, string}>
     */
    public function methodPairs(): array
    {
        $pairs = array_map(fn (string $line) => array_map('trim', explode('|', $line, 2)) + [1 => ''], $this->tr('methods'));

        return array_values(array_filter($pairs, fn (array $pair) => $pair[0] !== ''));
    }
}
