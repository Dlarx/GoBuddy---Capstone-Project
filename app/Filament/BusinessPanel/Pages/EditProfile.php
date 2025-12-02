<?php

namespace App\Filament\BusinessPanel\Pages;

use Filament\Forms;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Filament\Notifications\Notification;
use Filament\Forms\Concerns\InteractsWithForms;

class EditProfile extends Page implements Forms\Contracts\HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    protected static string $view = 'filament.business-panel.pages.edit-profile';
    protected static ?string $navigationLabel = 'My Profile';
    protected static ?string $title = 'Edit Profile';

    public ?array $data = [];

    protected function getFormStatePath(): string
    {
        return 'data';
    }

    public function mount(): void
    {
        $user = Auth::user();

        $this->form->fill([
            'name' => $user->name,
            'email' => $user->email,
        ]);
    }

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('name')
                ->label('Full Name')
                ->required(),

            Forms\Components\TextInput::make('email')
                ->email()
                ->label('Email')
                ->disabled()
                ->dehydrated(false),

            Forms\Components\Fieldset::make('Change Password')
                ->schema([
                    Forms\Components\TextInput::make('current_password')
                        ->label('Current Password')
                        ->password(),

                    Forms\Components\TextInput::make('new_password')
                        ->label('New Password')
                        ->password(),

                    Forms\Components\TextInput::make('new_password_confirmation')
                        ->label('Confirm New Password')
                        ->password()
                        ->same('new_password'),
                ]),
        ];
    }

    public function submit(): void
    {
        $user = Auth::user();
        $data = $this->form->getState();

        // Update name
        if (!empty($data['name'])) {
            $user->name = $data['name'];
        }

        // Update password if provided and correct
        if (!empty($data['current_password']) && !empty($data['new_password'])) {
            if (Hash::check($data['current_password'], $user->password)) {
                $user->password = Hash::make($data['new_password']);
                Notification::make()
                    ->title('Password changed successfully')
                    ->success()
                    ->send();
            } else {
                Notification::make()
                    ->title('Current password is incorrect')
                    ->danger()
                    ->send();
                return;
            }
        }

        $user->save();

        // re-login to refresh session data
        Auth::login($user);

        Notification::make()
            ->title('Profile updated successfully')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Forms\Components\Actions\Action::make('save')
                ->label('Save Changes')
                ->submit('submit'),
        ];
    }
}
