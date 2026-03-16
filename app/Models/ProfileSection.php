<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileSection extends Model
{
    protected $fillable = ['key', 'value'];

    public static function getValue(string $key, string $default = ''): string
    {
        $record = static::where('key', $key)->first();
        return $record ? (string) $record->value : $default;
    }
}
