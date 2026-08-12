<?php

namespace App\Filament\Pages;

use App\Models\SystemSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class SystemSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::Cog6Tooth;

    protected static ?string $navigationLabel = 'System Settings';

    /**
     * @var array<string, mixed>
     */
    public array $data = [];

    public function mount(): void
    {
        $this->form->fill(SystemSetting::current()->toArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Profile Limits')
                    ->description('Limits applied when an account creates profiles.')
                    ->icon(Heroicon::Users)
                    ->iconColor('primary')
                    ->aside()
                    ->schema([
                        TextInput::make('max_profiles_per_account')
                            ->label('Max profiles per account')
                            ->numeric()
                            ->minValue(1)
                            ->suffix('profiles')
                            ->required(),
                        TextInput::make('max_kids_profiles_per_account')
                            ->label('Max kids profiles per account')
                            ->numeric()
                            ->minValue(1)
                            ->suffix('profiles')
                            ->required(),
                    ])
                    ->columns(2),
                Section::make('Invite Token Defaults')
                    ->description('Default expiry applied to new subscription tokens when the admin leaves the expiry field blank.')
                    ->icon(Heroicon::Ticket)
                    ->iconColor('info')
                    ->aside()
                    ->schema([
                        TextInput::make('invite_token_default_expiry_days')
                            ->label('Default expiry')
                            ->helperText('Leave blank so tokens keep never expiring by default.')
                            ->numeric()
                            ->minValue(1)
                            ->suffix('days'),
                    ]),
                Section::make('Maintenance Mode')
                    ->description('Take the API offline for regular users while the admin panel stays reachable.')
                    ->icon(Heroicon::ExclamationTriangle)
                    ->iconColor('danger')
                    ->aside()
                    ->schema([
                        Toggle::make('maintenance_mode')
                            ->label('Enable maintenance mode')
                            ->onColor('danger')
                            ->onIcon(Heroicon::LockClosed)
                            ->offIcon(Heroicon::LockOpen)
                            ->live()
                            ->columnSpanFull(),
                        Textarea::make('maintenance_message')
                            ->label('Maintenance message')
                            ->helperText('Shown to regular users while maintenance mode is on.')
                            ->visible(fn (Get $get): bool => (bool) $get('maintenance_mode'))
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('form')
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([$this->getSaveFormAction()])
                            ->key('form-actions'),
                    ]),
            ]);
    }

    protected function getSaveFormAction(): Action
    {
        return Action::make('save')
            ->label('Save')
            ->submit('save')
            ->keyBindings(['mod+s']);
    }

    public function save(): void
    {
        SystemSetting::current()->update($this->form->getState());

        Notification::make()
            ->title('Settings saved')
            ->success()
            ->send();
    }

    public function getTitle(): string
    {
        return 'System Settings';
    }
}
