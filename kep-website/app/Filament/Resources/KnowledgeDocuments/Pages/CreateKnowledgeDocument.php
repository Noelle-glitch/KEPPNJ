<?php

namespace App\Filament\Resources\KnowledgeDocuments\Pages;

use App\Filament\Resources\KnowledgeDocuments\KnowledgeDocumentResource;
use App\Services\DocumentIngestionService;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Log;
use Throwable;

class CreateKnowledgeDocument extends CreateRecord
{
    protected static string $resource = KnowledgeDocumentResource::class;

    protected function afterCreate(): void
    {
        try {
            app(DocumentIngestionService::class)->ingest(
                $this->record
            );

            Notification::make()
                ->title('Dokumen berhasil diproses')
                ->success()
                ->send();

        } catch (Throwable $exception) {
            Log::error('Document ingestion failed.', [
                'document_id' => $this->record->id,
                'error' => $exception->getMessage(),
            ]);

            Notification::make()
                ->title('Dokumen berhasil diunggah, tetapi gagal diproses')
                ->body('Silakan periksa dokumen atau coba proses ulang.')
                ->danger()
                ->persistent()
                ->send();
        }
    }
}
