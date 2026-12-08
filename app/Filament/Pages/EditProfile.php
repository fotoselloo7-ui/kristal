<?php

namespace App\Filament\Pages;

use Filament\Auth\Pages\EditProfile as FilamentProfile;
use Filament\Schemas\Components\Component;
use Illuminate\Validation\Rules\Password;

class EditProfile extends FilamentProfile
{
    protected function getPasswordFormComponent(): Component
    {
        return parent::getPasswordFormComponent()->rule(Password::min(12))->maxLength(72);
    }
}
