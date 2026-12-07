<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogResource\Pages\ManageBlog;

class BlogResource extends ContentResource
{
    protected static ?string $slug = 'blog';
    protected static ?string $navigationLabel = 'Blog Yönetimi';
    protected static string | \UnitEnum | null $navigationGroup = 'İçerik';
    protected static ?int $navigationSort = 90;
    protected const CONTENT_TYPE = 'post';

    public static function getPages(): array
    {
        return ['index' => ManageBlog::route('/')];
    }
}
