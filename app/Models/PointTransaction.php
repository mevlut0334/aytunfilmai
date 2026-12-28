<?php

namespace App\Models;

use App\Models\Concerns\BelongsToApp;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PointTransaction extends Model
{
    use BelongsToApp;

    public const TYPE_AD = 'ad';

    public const TYPE_UNLOCK = 'unlock';

    protected $fillable = [
        'viewer_id',
        'amount',
        'type',
        'external_id',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
        ];
    }

    public function viewer(): BelongsTo
    {
        return $this->belongsTo(Viewer::class);
    }
}
