<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'path',
    ];

    // Compatibilidad en caso de referencias a 'name' o 'image_path'
    public function getNameAttribute(): ?string
    {
        return $this->title;
    }

    public function setNameAttribute(?string $value): void
    {
        $this->attributes['title'] = $value;
    }

    public function getImagePathAttribute(): ?string
    {
        return $this->path;
    }

    public function setImagePathAttribute(?string $value): void
    {
        $this->attributes['path'] = $value;
    }
}
