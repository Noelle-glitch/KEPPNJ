<?php

namespace App\Filament\Resources\Documents\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class DocumentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title')
                    ->label('Judul Dokumen'),

                TextEntry::make('category')
                    ->label('Kategori')
                    ->placeholder('-'),

                TextEntry::make('description')
                    ->label('Deskripsi')
                    ->placeholder('-')
                    ->columnSpanFull(),

                TextEntry::make('original_name')
                    ->label('Nama File'),

                TextEntry::make('file_size')
                    ->label('Ukuran File')
                    ->formatStateUsing(
                        fn ($state): string => $state
                            ? number_format($state / 1048576, 2) . ' MB'
                            : '-'
                    ),

                TextEntry::make('uploader.name')
                    ->label('Diunggah Oleh')
                    ->placeholder('-'),

                TextEntry::make('created_at')
                    ->label('Tanggal Upload')
                    ->dateTime('d M Y, H:i'),
            ]);
    }
}
