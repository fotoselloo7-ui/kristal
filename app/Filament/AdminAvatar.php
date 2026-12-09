<?php

namespace App\Filament;

use Filament\AvatarProviders\Contracts\AvatarProvider;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Model;

final class AdminAvatar implements AvatarProvider
{
    public function get(Model $record): string
    {
        preg_match_all('/[\p{L}\p{N}]+/u', Filament::getNameForDefaultAvatar($record), $words);
        $initials = collect($words[0])->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode('');
        $label = htmlspecialchars($initials ?: 'KG', ENT_XML1, 'UTF-8');
        $image = '<svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 64 64">'
            .'<circle cx="32" cy="32" r="32" fill="#173e50"/>'
            .'<text x="32" y="33" text-anchor="middle" dominant-baseline="middle" fill="#f4f9fc" font-family="system-ui,sans-serif" font-size="23">'.$label.'</text></svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($image);
    }
}
