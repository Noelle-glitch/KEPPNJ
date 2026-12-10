<?php

namespace App\Filament\Resources\KnowledgeDocuments\Tables;

use App\Models\KnowledgeDocument;
use App\Services\DocumentIngestionService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Log;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Throwable;

class KnowledgeDocumentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Judul Dokumen')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('document_type')
                    ->label('Jenis Dokumen')
                    ->searchable(),

                TextColumn::make('original_filename')
                    ->label('Nama File')
                    ->searchable()
                    ->limit(35),

                TextColumn::make('status')
                    ->label('Status Verifikasi')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'verified' => 'success',
                        'rejected' => 'danger',
                        default => 'warning',
                    }),

                TextColumn::make('ingestion_status')
                    ->label('Status Ingestion')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'completed' => 'success',
                        'processing' => 'info',
                        'failed' => 'danger',
                        default => 'warning',
                    }),

                TextColumn::make('verified_at')
                    ->label('Diverifikasi Pada')
                    ->dateTime()
                    ->placeholder('Belum diverifikasi')
                    ->sortable(),

                TextColumn::make('chunks_count')
                    ->label('Jumlah Chunk')
                    ->counts('chunks')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('embedding_status')
                    ->label('Status Embedding')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'completed' => 'success',
                        'processing' => 'info',
                        'failed' => 'danger',
                        default => 'warning',
                    })
                    ->tooltip(function (KnowledgeDocument $record): ?string {
                        return $record->embedding_status_description ?? null;
                    }),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
    EditAction::make(),

    Action::make('verifyDocument')
        ->label('Verifikasi')
        ->color('primary')
        ->visible(fn (KnowledgeDocument $record): bool =>
            $record->ingestion_status === 'completed'
        )
        ->action(function (KnowledgeDocument $record): void {
            try {
                $record->update([
                    'status' => 'verified',
                    'verified_at' => now(),
                ]);

                Notification::make()
                    ->title('Dokumen berhasil diverifikasi')
                    ->success()
                    ->send();

            } catch (Throwable $exception) {
                Log::error('Document verification failed.', [
                    'document_id' => $record->id,
                    'error' => $exception->getMessage(),
                ]);

                Notification::make()
                    ->title('Verifikasi gagal')
                    ->danger()
                    ->send();
            }
        }),

    Action::make('rejectDocument')
        ->label('Tolak')
        ->color('danger')
        ->visible(fn (KnowledgeDocument $record): bool =>
            $record->status !== 'rejected'
        )
        ->action(function (KnowledgeDocument $record): void {
            try {
                $record->update([
                    'status' => 'rejected',
                    'verified_at' => null,
                ]);

                Notification::make()
                    ->title('Dokumen ditolak')
                    ->danger()
                    ->send();

            } catch (Throwable $exception) {
                Log::error('Document rejection failed.', [
                    'document_id' => $record->id,
                    'error' => $exception->getMessage(),
                ]);

                Notification::make()
                    ->title('Penolakan gagal')
                    ->danger()
                    ->send();
            }
        }),

    Action::make('retryIngestion')
        ->label('Retry Processing')
        ->visible(fn (KnowledgeDocument $record): bool =>
            $record->ingestion_status === 'failed'
        )
        ->requiresConfirmation()
        ->action(function (KnowledgeDocument $record): void {
            try {
                app(DocumentIngestionService::class)
                    ->ingest($record);

                Notification::make()
                    ->title('Dokumen berhasil diproses ulang')
                    ->success()
                    ->send();

            } catch (Throwable $exception) {
                Log::error('Document retry failed.', [
                    'document_id' => $record->id,
                    'error' => $exception->getMessage(),
                ]);

                Notification::make()
                    ->title('Pemrosesan ulang gagal')
                    ->danger()
                    ->send();
            }
        }),
])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
