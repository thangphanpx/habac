<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'phone', 'email', 'topic', 'message', 'status', 'note'])]
class Inquiry extends Model
{
    protected $attributes = ['email' => '', 'message' => '', 'status' => 'new', 'note' => ''];
}
