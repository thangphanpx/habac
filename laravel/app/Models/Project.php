<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'client', 'description', 'capacity', 'technology', 'standard', 'image', 'category', 'position', 'published', 'title_en', 'description_en', 'capacity_en', 'technology_en', 'standard_en'])]
class Project extends Model
{
    use Publishable, Translatable;

    protected function casts(): array
    {
        return ['published' => 'boolean'];
    }
}
