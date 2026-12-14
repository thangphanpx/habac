<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'title', 'subtitle', 'image', 'intro', 'description', 'scope', 'position', 'published', 'title_en', 'subtitle_en', 'intro_en', 'description_en', 'scope_en'])]
class Service extends Model
{
    use Publishable, Translatable;

    protected function casts(): array
    {
        return ['scope' => 'array', 'scope_en' => 'array', 'published' => 'boolean'];
    }
}
