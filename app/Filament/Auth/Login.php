<?php

namespace App\Filament\Auth;

use App\Models\Setting;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Illuminate\Contracts\Support\Htmlable;

class Login extends BaseLogin
{
    protected string $view = 'filament.auth.login';

    public function hasLogo(): bool
    {
        return false;
    }

    public function getHeading(): string | Htmlable | null
    {
        return 'Login to Dashboard';
    }

    public function getSubheading(): string | Htmlable | null
    {
        return 'Manage categories, products, and prices from the SIMZO control center.';
    }

    public function form(Schema $schema): Schema
    {
        User::ensureDefaultSuperAdminExists();

        return $schema
            ->components([
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
            ]);
    }

    protected function getEmailFormComponent(): Component
    {
        $loginEmail = Setting::query()->value('support_email') ?: config('simzo.support_email');

        return TextInput::make('email')
            ->label('Email address')
            ->placeholder($loginEmail)
            ->email()
            ->required()
            ->autocomplete()
            ->autofocus();
    }

    protected function getPasswordFormComponent(): Component
    {
        return TextInput::make('password')
            ->label('Password')
            ->placeholder('Enter your password')
            ->password()
            ->revealable()
            ->autocomplete('current-password')
            ->required();
    }

    protected function getAuthenticateFormAction(): Action
    {
        return Action::make('authenticate')
            ->label('Sign in')
            ->submit('authenticate');
    }

    public function getMaxWidth(): Width | string | null
    {
        return Width::ScreenTwoExtraLarge;
    }
}
