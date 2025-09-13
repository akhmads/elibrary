<?php

namespace App\Filament\Resources\Books\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Group;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\CheckboxList;
use Filament\Infolists\Components\TextEntry;

class BookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make()
                    ->columnSpan(2)
                    ->columns(1)
                    ->schema([
                        Section::make()
                            ->columns(2)
                            ->schema([
                                TextInput::make('name')
                                    ->columnSpanFull()
                                    ->maxLength(255)
                                    ->required(),
                                TextInput::make('code')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true),
                                TextInput::make('edition'),
                                TextInput::make('author'),
                                TextInput::make('isbn')
                                    ->label('ISBN'),
                                TextInput::make('publication_year'),
                                Select::make('publisher_id')
                                    ->required()
                                    ->relationship('publisher','name')
                                    ->searchable()
                                    ->preload()
                                    ->optionsLimit(20)
                                    ->createOptionForm([
                                        TextInput::make('name')->required(),
                                    ]),
                            ]),

                        Section::make()
                            ->columns(2)
                            ->schema([
                                CheckboxList::make('categories')
                                    ->relationship('categories','name')
                                    ->columnSpanFull()
                                    ->columns(2)
                                    ->searchable(),
                            ]),
                    ]),

                Group::make()
                    ->schema([
                        Section::make()
                            ->schema([
                                FileUpload::make('cover')
                                    ->image()
                                    ->directory('images')
                                    ->disk('public'),
                            ]),

                        Section::make('Other')
                            ->hiddenOn('create')
                            ->columns(2)
                            ->schema([
                                TextEntry::make('created_at')
                                    ->dateTime(),
                                TextEntry::make('updated_at')
                                    ->dateTime(),
                            ])
                    ]),
            ]);
    }
}
