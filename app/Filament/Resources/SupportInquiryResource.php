<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InquiryResource\Pages\ManageSupport;

class SupportInquiryResource extends InquiryResource
{
    protected static ?string $slug = 'destek-talepleri';
    protected static ?string $pluralModelLabel = 'Destek Talepleri';
    protected const KIND = 'support';

    public static function getPages(): array
    {
        return ['index' => ManageSupport::route('/')];
    }
}
