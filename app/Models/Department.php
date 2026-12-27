<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'short_description', 'description', 'competencies', 'career_prospects', 'icon', 'image_path', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return ['competencies' => 'array', 'career_prospects' => 'array', 'is_active' => 'boolean'];
    }

    public function teachers(): HasMany
    {
        return $this->hasMany(Teacher::class);
    }

    public function news(): HasMany
    {
        return $this->hasMany(News::class);
    }
}
