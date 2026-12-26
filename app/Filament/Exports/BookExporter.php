<?php

namespace App\Filament\Exports;

use App\Models\Book;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Str;

class BookExporter extends Exporter
{
    protected static ?string $model = Book::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('title'),
            ExportColumn::make('subtitle'),
            ExportColumn::make('authors'),
            ExportColumn::make('summary'),
            ExportColumn::make('publication_date'),
            ExportColumn::make('isbn'),
            ExportColumn::make('publisher_id'),
            ExportColumn::make('link'),
            ExportColumn::make('image'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Export livres terminé ' . Str::of('row')->counted($export->successful_rows) . ' exporté(s).';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Str::of('row')->counted($failedRowsCount) . ' non exporté(s).';
        }

        return $body;
    }
}
