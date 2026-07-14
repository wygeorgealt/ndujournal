<?php

namespace App\Filament\Resources\PreliminaryResource\Pages;

use App\Filament\Resources\PreliminaryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPreliminary extends EditRecord
{
    protected static string $resource = PreliminaryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
