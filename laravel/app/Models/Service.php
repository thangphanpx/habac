<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'title', 'subtitle', 'image', 'intro', 'description', 'scope', 'position', 'published'])]
class Service extends Model
{
    use Publishable;

    protected function casts(): array
    {
        return ['scope' => 'array', 'published' => 'boolean'];
    }
}
