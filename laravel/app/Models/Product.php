<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'title', 'use_text', 'body', 'criteria', 'image', 'position', 'published'])]
class Product extends Model
{
    use Publishable;

    protected function casts(): array
    {
        return ['criteria' => 'array', 'published' => 'boolean'];
    }
}
