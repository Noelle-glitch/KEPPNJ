<?php

namespace App\Filament\Resources\KnowledgeDocuments\Pages;

use App\Filament\Resources\KnowledgeDocuments\KnowledgeDocumentResource;
use App\Services\DocumentIngestionService;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Log;
use Throwable;

class EditKnowledgeDocument extends EditRecord
{
    protected static string $resource = KnowledgeDocumentResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (
            isset($data['file_path']) &&
            $data['file_path'] !== $this->record->file_path
        ) {
            $data['status'] = 'pending';
            $data['verified_at'] = null;
        }

        return $data;
    }

    protected function afterSave(): void
    {
        if (!$this->record->wasChanged('file_path')) {
            return;
        }

        try {
            app(DocumentIngestionService::class)->ingest(
                $this->record
            );

            Notification::make()
                ->title('Dokumen berhasil diperbarui dan diproses')
                ->success()
                ->send();

        } catch (Throwable $exception) {
            Log::error('Document re-ingestion failed.', [
                'document_id' => $this->record->id,
                'error' => $exception->getMessage(),
            ]);

            Notification::make()
                ->title('Dokumen diperbarui, tetapi gagal diproses')
                ->body('Silakan periksa dokumen atau coba proses ulang.')
                ->danger()
                ->persistent()
                ->send();
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
