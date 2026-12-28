<?php

namespace App\Models;

use App\Models\Concerns\BelongsToApp;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ViewerListItem extends Model
{
    use BelongsToApp;

    protected $fillable = [
        'viewer_id',
        'series_id',
    ];

    public function viewer(): BelongsTo
    {
        return $this->belongsTo(Viewer::class);
    }

    public function series(): BelongsTo
    {
        return $this->belongsTo(Series::class);
    }
}
