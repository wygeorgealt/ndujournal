<?php

namespace App\Filament\Resources\PreliminaryResource\Pages;

use App\Filament\Resources\PreliminaryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPreliminaries extends ListRecords
{
    protected static string $resource = PreliminaryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
