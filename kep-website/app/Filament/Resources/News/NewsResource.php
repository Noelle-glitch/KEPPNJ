<?php

namespace App\Filament\Resources\News;

use App\Filament\Resources\News\Pages;
use App\Models\News;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class NewsResource extends Resource
{
    protected static ?string $model = News::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Konten';

    protected static ?string $modelLabel = 'Warta & Berita';

    protected static ?string $pluralModelLabel = 'Warta & Berita';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Warta')
                ->schema([
                    TextInput::make('title')
                        ->label('Judul Warta')
                        ->default('Warta PNJ')
                        ->required(),

                    TextInput::make('edition')
                        ->label('Edisi (Periode)')
                        ->placeholder('Januari - Maret 2023')
                        ->required(),

                    TextInput::make('year')
                        ->label('Tahun')
                        ->placeholder('2023')
                        ->required(),

                    FileUpload::make('cover_image')
                        ->label('Sampul Warta (Gambar / Cover)')
                        ->image()
                        ->visibility('public')
                        ->disk('public')
                        ->directory('warta-covers')
                        ->imageEditor()
                        ->required()
                        ->helperText('Upload gambar sampul Warta (JPEG/PNG). Ini yang akan muncul di halaman depan.'),

                    FileUpload::make('file_path')
                        ->label('Upload File PDF Warta (Opsional)')
                        ->directory('warta-docs')
                        ->acceptedFileTypes(['application/pdf'])
                        ->helperText('Upload PDF jika ingin dibaca langsung via Flipbook.'),

                    TextInput::make('external_link')
                        ->label('Atau Link Flipbook External')
                        ->url()
                        ->placeholder('https://online.fliphtml5.com/dwbih/hanh/'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover_image')
                    ->label('Sampul')
                    ->square(),

                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable(),

                TextColumn::make('edition')
                    ->label('Edisi'),

                TextColumn::make('year')
                    ->label('Tahun')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNews::route('/'),
            'create' => Pages\CreateNews::route('/create'),
            'edit' => Pages\EditNews::route('/{record}/edit'),
        ];
    }
}