<?php

namespace App\Filament\Desk\IntegrationResource\Pages;

use App\Filament\Desk\IntegrationResource;
use Filament\Resources\Pages\ListRecords as BasePage;

class ListRecords extends BasePage
{
    protected static string $resource = IntegrationResource::class;
}
