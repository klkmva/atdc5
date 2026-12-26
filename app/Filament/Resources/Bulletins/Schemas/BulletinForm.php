<?php

namespace App\Filament\Resources\Bulletins\Schemas;

use Filament\Forms\Components\Select;
// use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Forms\Components\RichEditor;
use Illuminate\Database\Eloquent\Builder;

class BulletinForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('tabs')->tabs([
                    Tab::make('Contenu')
                        ->schema([
                            TextInput::make('number')
                                ->label('Numéro')
                                ->columnSpan(1),
                            TextInput::make('period')
                                ->label('Période')
                                ->columnSpan(1),
                            Select::make('events')
                                ->multiple()
                                ->label('Évènements')
                                ->relationship(
                                    name: 'events',
                                    titleAttribute: 'title',
                                    modifyQueryUsing: fn (Builder $query) => $query->where('date', '>=', today()),
                                    )
                                ->searchable(['title'])
                                ->preload()
                                ->columnSpan(1),
                            Select::make('news')
                                ->multiple()
                                ->label('Actualités')
                                ->relationship(
                                    name: 'news',
                                    titleAttribute: 'title',
                                    modifyQueryUsing: fn(Builder $query) => $query->where('date', '>=', today()),
                                )
                                ->preload()
                                ->columnSpan(1),
                            ])->columns(2),
                    Tab::make('Éditorial')
                        ->schema([
                            TextInput::make('edito_title')
                                ->label('Titre'),
                            RichEditor::make('edito_text')
                                ->hiddenLabel()
                                ->placeholder('Texte de l\'édito...')
                                ->columnSpanFull(),
                        ]),
                    Tab::make('Amis de l\'Huma')
                        ->schema([
                            RichEditor::make('huma')
                                ->label('Évènements')
                                ->placeholder('Description des événements...')
                                ->columnSpan(4),
                                ]),
                ])
                ->activeTab(1)
                ->columnSpanFull()
            ]);
    }
}
