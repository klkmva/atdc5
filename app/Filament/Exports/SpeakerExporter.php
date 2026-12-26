<?php

namespace App\Filament\Exports;

use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Str;
use App\Models\Speaker;

class SpeakerExporter extends Exporter
{
    protected static ?string $model = Speaker::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('first_name'),
            ExportColumn::make('last_name'),
            ExportColumn::make('info'),
            ExportColumn::make('image'),
            ExportColumn::make('contact_id'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Export des intervenants terminé ' . Str::of('row')->counted($export->successful_rows) . ' exporté(s).';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Str::of('row')->counted($failedRowsCount) . ' non exporté(s).';
        }

        return $body;
    }
}
