<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InquiryResource\Pages\ManageMessages;

class MessageInquiryResource extends InquiryResource
{
    protected static ?string $slug = 'iletisim-mesajlari';
    protected static ?string $pluralModelLabel = 'İletişim Mesajları';
    protected const KIND = 'message';

    public static function getPages(): array
    {
        return ['index' => ManageMessages::route('/')];
    }
}
