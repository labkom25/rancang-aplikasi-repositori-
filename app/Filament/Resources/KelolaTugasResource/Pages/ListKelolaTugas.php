<?php

namespace App\Filament\Resources\KelolaTugasResource\Pages;

use App\Filament\Resources\KelolaTugasResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKelolaTugas extends ListRecords
{
    protected static string $resource = KelolaTugasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
