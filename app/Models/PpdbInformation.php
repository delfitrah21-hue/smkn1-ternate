<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PpdbInformation extends Model
{
    use HasFactory;

    protected $fillable = ['author_id', 'academic_year', 'title', 'description', 'requirements', 'schedule', 'procedure', 'faq', 'registration_url', 'registration_opens_at', 'registration_closes_at', 'announcement_at', 'status', 'is_active'];

    protected function casts(): array
    {
        return ['requirements' => 'array', 'schedule' => 'array', 'procedure' => 'array', 'faq' => 'array', 'registration_opens_at' => 'date', 'registration_closes_at' => 'date', 'announcement_at' => 'date', 'is_active' => 'boolean'];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
