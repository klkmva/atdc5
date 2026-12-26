<?php

namespace App\Filament\Exports;

use App\Models\Event;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Str;

class EventExporter extends Exporter
{
    protected static ?string $model = Event::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('date'),
            ExportColumn::make('time'),
            ExportColumn::make('location_id'),
            ExportColumn::make('book_id'),
            ExportColumn::make('title'),
            ExportColumn::make('subtitle'),
            ExportColumn::make('image'),
            ExportColumn::make('info'),
            ExportColumn::make('published'),
            ExportColumn::make('canceled'),
            ExportColumn::make('youtube_id'),
            ExportColumn::make('dailymotion_id'),
            ExportColumn::make('spectators_counter'),
            ExportColumn::make('books_counter'),
            ExportColumn::make('travel_cost'),
            ExportColumn::make('meal_cost'),
            ExportColumn::make('hotel_cost'),
            ExportColumn::make('youtube_id'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Export des évènements terminés ' . Str::of('row')->counted($export->successful_rows) . ' exporté(s).';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Str::of('row')->counted($failedRowsCount) . ' non importé(s).';
        }

        return $body;
    }
}
