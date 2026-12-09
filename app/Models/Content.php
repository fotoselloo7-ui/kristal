<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    protected $fillable = ['type', 'locale', 'slug', 'title', 'excerpt', 'body', 'cover_path', 'meta', 'status', 'sort_order', 'published_at'];

    protected function casts(): array
    {
        return ['meta' => 'array', 'published_at' => 'datetime', 'sort_order' => 'integer'];
    }

    public function label(): string
    {
        return trim($this->title.' '.($this->meta['subtitle'] ?? ''));
    }

    public function cover(): ?string
    {
        return $this->meta['cover_upload'] ?? $this->cover_path;
    }

    public function publicationDate(): ?\Illuminate\Support\Carbon
    {
        return $this->published_at ?? $this->created_at;
    }
}
