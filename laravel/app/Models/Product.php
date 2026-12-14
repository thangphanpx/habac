<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'title', 'use_text', 'body', 'criteria', 'image', 'position', 'published', 'title_en', 'use_text_en', 'body_en', 'criteria_en'])]
class Product extends Model
{
    use Publishable, Translatable;

    protected function casts(): array
    {
        return ['criteria' => 'array', 'criteria_en' => 'array', 'published' => 'boolean'];
    }
}
