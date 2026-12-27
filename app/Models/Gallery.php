<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = ['news_id', 'author_id', 'title', 'media_type', 'disk', 'file_path', 'thumbnail_path', 'video_url', 'caption', 'event_date', 'is_published', 'sort_order'];

    protected function casts(): array
    {
        return ['event_date' => 'date', 'is_published' => 'boolean'];
    }

    public function news(): BelongsTo
    {
        return $this->belongsTo(News::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
