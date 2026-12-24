<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentRequestImage extends Model
{
    public const TYPE_CHARACTER = 'character';     // Karakter görseli
    public const TYPE_ENVIRONMENT = 'environment'; // Ortam görseli

    // Talep başına karakter ve ortam görsellerinin toplamı.
    public const MAX_PER_REQUEST = 10;

    protected $fillable = [
        'content_request_id',
        'type',
        'name',
        'path',
    ];

    public function contentRequest(): BelongsTo
    {
        return $this->belongsTo(ContentRequest::class);
    }
}
