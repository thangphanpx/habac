<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/** Chữ hoặc ảnh của trang đã được sửa trong quản trị, đè lên bản gốc trong view (xem App\Support\PageTexts). */
#[Fillable(['hash', 'key', 'vi', 'en'])]
class Text extends Model
{
    protected $primaryKey = 'hash';

    protected $keyType = 'string';

    public $incrementing = false;

    public $timestamps = false;
}
