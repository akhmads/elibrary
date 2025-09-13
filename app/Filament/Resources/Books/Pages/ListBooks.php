<?php

namespace App\Filament\Resources\Books\Pages;

use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use App\Filament\Imports\BookImporter;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\Books\BookResource;

class ListBooks extends ListRecords
{
    protected static string $resource = BookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ImportAction::make('import')
                ->importer(BookImporter::class)
                ->label('Import'),
            CreateAction::make(),
        ];
    }
}
