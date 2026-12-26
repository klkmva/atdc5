<?php

namespace App\Filament\Resources\Events\Tables;

use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Tables\Columns\CopyUrlAnnonce;
use Filament\Actions\ImportAction;
use App\Filament\Imports\EventImporter;
use App\Filament\Exports\EventExporter;
use Filament\Actions\ExportAction;
use Filament\Actions\Action;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use App\Mail\Announce;
use Illuminate\Support\Facades\Mail;

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('shortdate')
                    ->label('Date')
                    ->width('10rem')
                    ->sortable(query: function (Builder $query, string $direction): Builder {
                        return $query
                            ->orderBy('date', $direction);
                    }),
                TextColumn::make('title')
                    ->label('Titre')
                    ->searchable(),
                CopyUrlAnnonce::make('annonce')
                    ->label('')
                    ->width('3rem'),
            ])
            ->filters([
                Filter::make('à venir')
                    ->query(fn($query) => $query->where('date', '>=', today())),
                Filter::make('passées')
                    ->query(fn($query) => $query->where('date', '<', today())),
            ])
            ->recordActions([
                DeleteAction::make()
                    ->icon('heroicon-o-trash')
                    ->iconButton()
                    ->requiresConfirmation(),
                // Action::make('sendmail')
                //         ->schema([
                //             Radio::make('sendto')
                //                 ->options([
                //                     'send' => 'la liste de diffusion',
                //                     'test' => 'une adresse test'
                //                 ])
                //                 ->label('Envoyer l\'annonce à')
                //                 ->inline()
                //                 ->live(),
                //             TextInput::make('mail')
                //                 ->label('adresse mail de test')
                //                 ->email()
                //                 ->required()
                //                 ->default(auth()->user()->getAuthIdentifier())
                //                 ->disabled(fn(Get $get) => $get->string('sendto') == 'send')
                //         ])
                //         ->modalSubmitActionLabel('Envoyer')
                //         ->modalCancelActionLabel('Annuler')
                //         ->action(function (array $data, $record) {
                //             $to = $data['sendto'] == 'send' ? env('MAIL_LIST', 'listededif@amisdutempsdescerises.org') : $data['mail'];
                //             Mail::to($to)->send(new Announce($record));
                //         }),
            ])
            ->toolbarActions([
                ExportAction::make()
                    ->exporter(EventExporter::class)
                    ->visible(auth()->user()->hasRole('super'))
                    ->color('primary'),
                ImportAction::make()
                    ->importer(EventImporter::class)
                    ->color('primary'),
            ])
            ->defaultSort('date', 'desc');
    }
}
