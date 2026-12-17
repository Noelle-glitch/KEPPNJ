<?php

namespace App\Filament\Resources\Documents\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul Dokumen')
                    ->required()
                    ->maxLength(255),

                Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'SOP' => 'SOP',
                        'Panduan' => 'Panduan',
                        'Surat' => 'Surat',
                        'Laporan' => 'Laporan',
                        'Template' => 'Template',
                        'Lainnya' => 'Lainnya',
                    ])
                    ->searchable(),

                Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(4)
                    ->columnSpanFull(),

                FileUpload::make('file_path')
                    ->label('File Dokumen')
                    ->disk('documents')
                    ->directory('internal')
                    ->visibility('private')
                    ->acceptedFileTypes([
                        'application/pdf',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                    ])
                    ->rules([
                        'extensions:pdf,docx,xlsx,pptx',
                        'mimes:pdf,docx,xlsx,pptx',
                    ])
                    ->maxSize(20480)
                    ->storeFileNamesIn('original_name')
                    ->required(fn(string $operation): bool => $operation === 'create')
                    ->preserveFilenames(false)
                    ->columnSpanFull(),
            ]);
    }
}
