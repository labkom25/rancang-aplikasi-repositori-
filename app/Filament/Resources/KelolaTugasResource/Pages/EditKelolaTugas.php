<?php

namespace App\Filament\Resources\KelolaTugasResource\Pages;

use App\Filament\Resources\KelolaTugasResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKelolaTugas extends EditRecord
{
    protected static string $resource = KelolaTugasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
