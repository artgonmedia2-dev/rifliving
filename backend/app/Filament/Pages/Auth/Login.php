<?php

namespace App\Filament\Pages\Auth;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\TextInput;
use Filament\Actions\Action;
use Filament\Support\Enums\Size;
use Illuminate\Contracts\Support\Htmlable;

class Login extends \Filament\Auth\Pages\Login
{
    protected string $view = 'auth.login';
    // protected static string $view = 'filament-panels::pages.auth.login';
    
    protected static string $layout = 'layouts.guest';
    
    public function getTitle(): string|Htmlable
    {
        return 'Connexion - Rifliving';
    }
    
    public function getHeading(): string|Htmlable
    {
        return '';
    }
    
    // Formulaire optimisé avec meilleures pratiques
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->autocomplete('email')
                    ->autofocus()
                    ->maxLength(255)
                    ->extraInputAttributes([
                        'inputmode' => 'email',
                        'autocapitalize' => 'none',
                        'autocorrect' => 'off',
                        'spellcheck' => 'false',
                    ]),
                    
                TextInput::make('password')
                    ->label('Mot de passe')
                    ->password()
                    ->revealable()
                    ->required()
                    ->autocomplete('current-password')
                    ->extraInputAttributes([
                        'minlength' => '8',
                    ]),
            ])
            ->statePath('data');
    }

    /**
     * Personnaliser les actions du formulaire pour utiliser notre design
     */
    public function getFormActions(): array
    {
        return [
            $this->getAuthenticateFormAction(),
        ];
    }

    protected function getAuthenticateFormAction(): Action
    {
        return Action::make('authenticate')
            ->label('Se connecter')
            ->submit('authenticate')
            ->keyBindings(['mod+s'])
            ->size(Size::Large)
            ->extraAttributes([
                'class' => 'submit-button w-full',
            ]);
    }
}
