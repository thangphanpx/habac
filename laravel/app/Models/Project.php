<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use App\Models\Concerns\Translatable;
use App\Support\Roles;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'client', 'description', 'capacity', 'technology', 'standard', 'image', 'category', 'position', 'published', 'title_en', 'client_en', 'description_en', 'capacity_en', 'technology_en', 'standard_en'])]
class Project extends Model
{
    use Publishable, Translatable {
        missingEnglish as private missingInAnyField;
    }

    /** Website chỉ dùng một số ô tùy nhóm công trình (tên hạng mục dùng ở mọi nhóm). Form ẩn các ô còn lại nhưng vẫn giữ dữ liệu. */
    public const FIELD_GROUPS = [
        'client' => 'done ongoing', 'capacity' => 'done', 'technology' => 'done', 'standard' => 'done', 'description' => 'done photo', 'image' => 'done photo',
    ];

    protected function casts(): array
    {
        return ['published' => 'boolean'];
    }

    /** done, ongoing, hoặc photo với mọi nhóm ảnh trong thư viện. */
    public function group(): string
    {
        return isset(Roles::PROJECT_CATEGORIES[$this->category]) ? $this->category : 'photo';
    }

    /** Ảnh tạm mà ContentController gán cho công trình đang triển khai; website không hiện ảnh của nhóm này. */
    public function hasPlaceholderImage(): bool
    {
        return $this->category === 'ongoing' && $this->image === asset_image('construction');
    }

    /** @return list<string> như Translatable, bỏ các ô mà nhóm này không dùng */
    public function missingEnglish(): array
    {
        return array_values(array_filter($this->missingInAnyField(), fn (string $field) => str_contains(self::FIELD_GROUPS[$field] ?? $this->group(), $this->group())));
    }
}
