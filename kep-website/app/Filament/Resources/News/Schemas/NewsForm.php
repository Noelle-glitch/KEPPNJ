<?php

namespace App\Filament\Resources\News\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class NewsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Warta')
                ->schema([
                    TextInput::make('title')
                        ->label('Judul Warta')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('edition')
                        ->label('Edisi')
                        ->required(),

                    TextInput::make('year')
                        ->label('Tahun')
                        ->required()
                        ->numeric(),

                    FileUpload::make('cover_image')
                        ->label('Gambar Sampul')
                        ->image()
                        ->disk('public')
                        ->directory('news/covers'),

                    FileUpload::make('file_path')
                        ->label('File PDF')
                        ->acceptedFileTypes(['application/pdf'])
                        ->disk('public')
                        ->directory('news/pdfs'),

                    TextInput::make('external_link')
                        ->label('Link Flipbook')
                        ->url()
                        ->maxLength(2048),
                ])
                ->columns(2),
        ]);
    }
}
