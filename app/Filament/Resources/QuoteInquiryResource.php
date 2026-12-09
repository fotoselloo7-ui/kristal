<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InquiryResource\Pages\ManageQuotes;

class QuoteInquiryResource extends InquiryResource
{
    protected static ?string $slug = 'teklif-talepleri';
    protected static ?string $pluralModelLabel = 'Teklif Talepleri';
    protected const KIND = 'quote';

    public static function getPages(): array
    {
        return ['index' => ManageQuotes::route('/')];
    }
}
