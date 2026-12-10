<?php

namespace App\Filament\Resources\DashboardStats;

use App\Filament\Resources\DashboardStats\Pages;
use App\Models\DashboardStat;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class DashboardStatResource extends Resource
{
    protected static ?string $model = DashboardStat::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Konten';

    protected static ?string $modelLabel = 'Statistik Dashboard';

    protected static ?string $pluralModelLabel = 'Statistik Dashboard';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Kartu Angka Statistik Dashboard')->schema([
                TextInput::make('total_submissions')
                    ->label('Total Submissions')
                    ->numeric()
                    ->default(128)
                    ->required(),

                TextInput::make('approved')
                    ->label('Approved (Disetujui)')
                    ->numeric()
                    ->default(96)
                    ->required(),

                TextInput::make('in_progress')
                    ->label('In Progress (Dalam Proses)')
                    ->numeric()
                    ->default(21)
                    ->required(),

                TextInput::make('revision_rejected')
                    ->label('Revision / Rejected (Revisi/Ditolak)')
                    ->numeric()
                    ->default(11)
                    ->required(),

                TextInput::make('avg_processing_days')
                    ->label('Rata-rata Waktu Proses (Hari)')
                    ->numeric()
                    ->default(14)
                    ->required(),
            ]),

            Section::make('Breakdown Kategori Chart')->schema([
                TextInput::make('kepk_health_count')
                    ->label('Jumlah KEPK (Kesehatan)')
                    ->numeric()
                    ->default(60)
                    ->required(),

                TextInput::make('kepsh_social_count')
                    ->label('Jumlah KEPSH (Sosial Humaniora)')
                    ->numeric()
                    ->default(40)
                    ->required(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('total_submissions')->label('Total Submissions'),
            TextColumn::make('approved')->label('Approved'),
            TextColumn::make('in_progress')->label('In Progress'),
            TextColumn::make('revision_rejected')->label('Revision/Rejected'),
            TextColumn::make('avg_processing_days')->label('Avg Days'),
        ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDashboardStats::route('/'),
            'create' => Pages\CreateDashboardStat::route('/create'),
            'edit' => Pages\EditDashboardStat::route('/{record}/edit'),
        ];
    }
}