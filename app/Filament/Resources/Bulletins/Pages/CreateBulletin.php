<?php

namespace App\Filament\Resources\Bulletins\Pages;

use App\Filament\Resources\Bulletins\BulletinResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBulletin extends CreateRecord
{
    use \App\RedirectIndex;

    protected static string $resource = BulletinResource::class;
}
