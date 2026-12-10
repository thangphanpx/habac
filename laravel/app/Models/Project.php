<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'client', 'description', 'capacity', 'technology', 'standard', 'image', 'category', 'position', 'published'])]
class Project extends Model
{
    use Publishable;

    protected function casts(): array
    {
        return ['published' => 'boolean'];
    }
}
