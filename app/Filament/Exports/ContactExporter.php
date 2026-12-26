<?php

namespace App\Filament\Exports;

use App\Models\Contact;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Str;

class ContactExporter extends Exporter
{
    protected static ?string $model = Contact::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('first_name'),
            ExportColumn::make('last_name'),
            ExportColumn::make('company'),
            ExportColumn::make('email'),
            ExportColumn::make('phone1'),
            ExportColumn::make('phone2'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Export des contacts terminé ' . Str::of('row')->counted($export->successful_rows) . ' exporté(s).';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Str::of('row')->counted($failedRowsCount) . ' non exporté(s).';
        }

        return $body;
    }
}
