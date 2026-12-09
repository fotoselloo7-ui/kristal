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

    protected static function booted(): void
    {
        static::saving(function (self $record): void {
            if ($record->type !== 'post') {
                return;
            }
            if ($record->isDirty('status') && $record->status === 'published' && ! $record->published_at) {
                $record->published_at = now();
            }
            $prefix = '/'.config('kristal.collections.post.0').'/';
            if ($record->exists && $record->isDirty('slug') && ($record->meta['canonical'] ?? null) === $prefix.$record->getOriginal('slug')) {
                $record->meta = array_replace($record->meta, ['canonical' => $prefix.$record->slug]);
            }
        });
    }

    public function editorialWordCount(): int
    {
        $meta = $this->meta ?? [];
        $paragraphs = [$this->body ?? '', ...array_column($meta['faq'] ?? [], 'answer')];
        foreach ($meta['blocks'] ?? [] as $block) {
            $paragraphs[] = $block['text'] ?? '';
            array_push($paragraphs, ...array_column($block['subsections'] ?? [], 'text'));
        }

        return preg_match_all('/[\p{L}\p{N}]+(?:[’\x27-][\p{L}\p{N}]+)*/u', implode(' ', $paragraphs)) ?: 0;
    }
}
