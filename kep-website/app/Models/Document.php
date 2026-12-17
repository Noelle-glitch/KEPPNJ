<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Document extends Model
{
    protected ?string $previousFilePath = null;

    protected $fillable = [
        'title',
        'category',
        'description',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'uploaded_by',
    ];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    protected static function booted(): void
    {
        static::creating(function (Document $document) {
            $document->uploaded_by = auth()->id();
        });

        static::saving(function (Document $document) {
            if (! $document->file_path) {
                return;
            }

            $disk = Storage::disk('documents');

            if (! $disk->exists($document->file_path)) {
                return;
            }

            $document->mime_type = Storage::disk('documents')
                ->mimeType($document->file_path);

            $document->file_size = $disk->size($document->file_path);
        });

        static::updating(function (Document $document) {
            if ($document->isDirty('file_path')) {
                $document->previousFilePath = $document->getOriginal('file_path');
            }
        });

        static::updated(function (Document $document) {
            if ($document->previousFilePath) {
                Storage::disk('documents')->delete(
                    $document->previousFilePath
                );

                $document->previousFilePath = null;
            }
        });

        static::deleting(function (Document $document) {
            if ($document->file_path) {
                Storage::disk('documents')->delete($document->file_path);
            }
        });
    }
}
