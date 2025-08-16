<?php

namespace App\Filament\Pages\Auth;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Auth\EditProfile as BaseEditProfile;

class EditProfile extends BaseEditProfile
{
    // The key method to override in Filament v3 is form()
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                // This component is pre-built into the base class
                $this->getNameFormComponent(),

                // This one too
                $this->getEmailFormComponent(),

                // ===============================================
                //          ADD YOUR NEW PHONE FIELD HERE
                // ===============================================
                TextInput::make('phone')
                    ->label('Phone Number')
                    ->tel() // Renders as <input type="tel">
                    ->nullable(), // Or ->required() if it's mandatory
                // ===============================================

                // And the password fields
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),
            ]);
    }
}