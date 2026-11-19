<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doc extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'path',
    ];

    public function getNameAttribute(): ?string
    {
        return $this->title;
    }

    public function setNameAttribute(?string $value): void
    {
        $this->attributes['title'] = $value;
    }

    public function getFilePathAttribute(): ?string
    {
        return $this->path;
    }

    public function setFilePathAttribute(?string $value): void
    {
        $this->attributes['path'] = $value;
    }
}
