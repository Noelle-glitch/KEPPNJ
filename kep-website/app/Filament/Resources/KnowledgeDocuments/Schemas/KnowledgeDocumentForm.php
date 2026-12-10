<?php

namespace App\Filament\Resources\KnowledgeDocuments\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class KnowledgeDocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),

                Textarea::make('description')
                    ->columnSpanFull(),

                TextInput::make('document_type')
                    ->label('Document Type'),

                FileUpload::make('file_path')
                    ->label('Upload DOCX')
                    ->disk('local')
                    ->directory('knowledge-base')
                    ->acceptedFileTypes([
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    ])
                    ->rules(['mimes:docx'])
                    ->maxSize(10240)
                    ->storeFileNamesIn('original_filename')
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->helperText('DOCX only. Maximum file size: 10 MB.')
                    ->columnSpanFull(),

                TextInput::make('source_url')
                    ->url(),

                TextInput::make('version')
                    ->maxLength(255),

                Textarea::make('ingestion_error')
                    ->label('Error Ingesti')
                    ->readOnly()
                    ->columns(3)
                    ->maxLength(500)
                    ->hiddenOn(['view'])
                    ->dehydrated(false),
            ]);
    }
}
