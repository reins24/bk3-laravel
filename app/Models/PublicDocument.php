<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublicDocument extends Model
{
    protected $fillable = ['title', 'category', 'file_path', 'file_type', 'file_size', 'year', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function getFileSizeFormattedAttribute(): string
    {
        $kb = $this->file_size / 1024;
        return $kb >= 1024
            ? number_format($kb / 1024, 2) . ' MB'
            : number_format($kb, 0) . ' KB';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->latest();
    }
}
