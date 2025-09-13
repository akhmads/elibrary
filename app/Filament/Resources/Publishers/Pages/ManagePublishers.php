<?php

namespace App\Filament\Resources\Publishers\Pages;

use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use App\Filament\Imports\PublisherImporter;
use Filament\Resources\Pages\ManageRecords;
use App\Filament\Resources\Publishers\PublisherResource;

class ManagePublishers extends ManageRecords
{
    protected static string $resource = PublisherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ImportAction::make('import')
                ->importer(PublisherImporter::class)
                ->label('Import'),
            CreateAction::make(),
        ];
    }
}
