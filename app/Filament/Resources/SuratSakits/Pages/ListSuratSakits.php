<?php

namespace App\Filament\Resources\SuratSakits\Pages;

use App\Filament\Resources\SuratSakits\SuratSakitResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSuratSakits extends ListRecords
{
    protected static string $resource = SuratSakitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
