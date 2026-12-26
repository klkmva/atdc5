<?php

namespace App\Filament\Resources\Members\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use \Filament\Forms\Components\TextInput;
use \Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;

class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('tabs')->tabs([
                    Tab::make('Identité')->schema([
                        TextInput::make('first_name')
                            ->label('Prénom')
                            ->maxLength(255)
                            ->nullable(),
                        TextInput::make('last_name')
                            ->label('Nom de famille')
                            ->required()
                            ->maxLength(255),
                        Radio::make('gender')
                            ->label('Genre')
                            ->default('x')
                            ->options([
                                'x' => 'Non précisé',
                                'f' => 'Femme',
                                'h' => 'Homme',
                            ])
                            ->inline(),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(45)
                            ->nullable()
                            ->columnSpan(1),
                        DatePicker::make('date')
                            ->label('Date d\'adhésion')
                            ->default(today())
                            ->columnSpan(1),
                        
                    ])->columns(3),
                    Tab::make('Adresse')->schema([
                        Textarea::make('address')
                            ->label('Adresse')
                            ->columnSpanFull(),
                        TextInput::make('code')
                            ->label('Code postal')
                            ->columnSpan(1),
                        TextInput::make('city')
                            ->label('Commune')
                            ->columnSpan(3),
                    ])->columns(4),
                ]),
            ]);
    }
}
