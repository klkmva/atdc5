<?php

namespace App\Filament\Resources\Bulletins\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Filament\Tables\Columns\EditBulletin;
use Filament\Actions\Action;
use App\Models\Bulletin;

class BulletinsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('number')
                    ->label('Numéro'),
                TextColumn::make('period')
                    ->label('Période'),
                // EditBulletin::make('edit')
                //     ->label('')
                //     ->width('3rem'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('edt')
                    ->url(fn (Bulletin $record): string => route('editbull', ['id' => $record->id]))
                    ->openUrlInNewTab()
                    ->icon('gmdi-edit')
                    ->hiddenLabel(),
            ])
            ->toolbarActions([
                //
            ]);
    }
}
