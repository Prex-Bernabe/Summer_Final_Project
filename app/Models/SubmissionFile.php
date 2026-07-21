<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubmissionFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'sales_submission_id',
        'file_type',
        'original_name',
        'stored_path',
        'mime_type',
        'size_bytes',
    ];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(SalesSubmission::class, 'sales_submission_id');
    }

    public function humanSize(): string
    {
        $bytes = $this->size_bytes;

        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' MB';
        }

        if ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' KB';
        }

        return $bytes . ' B';
    }
}
