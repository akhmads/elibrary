<?php

namespace App\Filament\Resources\Libraries\Pages;

use App\Filament\Resources\Libraries\LibraryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageLibraries extends ManageRecords
{
    protected static string $resource = LibraryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
