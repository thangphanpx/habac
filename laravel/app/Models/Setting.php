<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/** Thông tin công ty dạng key/value: company, address, phone, email. */
#[Fillable(['key', 'value'])]
class Setting extends Model
{
    public const KEYS = ['company', 'address', 'phone', 'email'];

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    public $timestamps = false;

    /** @return array<string, string> */
    public static function values(): array
    {
        return static::query()->pluck('value', 'key')->all() + array_fill_keys(self::KEYS, '');
    }
}
