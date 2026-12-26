<?php

namespace App\Filament\Exports;

use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Str;
use App\Models\Location;

class LocationExporter extends Exporter
{
    protected static ?string $model = Location::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('name'),
            ExportColumn::make('address'),
            ExportColumn::make('google_maps_url'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Export emplacements terminé ' . Str::of('row')->counted($export->successful_rows) . ' exporté(s).';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Str::of('row')->counted($failedRowsCount) . ' non exporté(s).';
        }

        return $body;
    }
}
