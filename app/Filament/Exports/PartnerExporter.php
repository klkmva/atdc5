<?php

namespace App\Filament\Exports;

use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Str;
use App\Models\Partner;

class PartnerExporter extends Exporter
{
    protected static ?string $model = Partner::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('name'),
            ExportColumn::make('short_name'),
            ExportColumn::make('website'),
            ExportColumn::make('contact_id'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Export des partenaires terminé ' . Str::of('row')->counted($export->successful_rows) . ' exporté(s).';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Str::of('row')->counted($failedRowsCount) . ' non exporté(s).';
        }

        return $body;
    }
}
