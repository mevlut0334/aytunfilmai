<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UiTranslation extends Model
{
    protected $fillable = [
        'language_id',
        'key',
        'value',
    ];

    public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class);
    }

    /**
     * Seçilen dilin tüm metinleri; eksik olanlar varsayılan dilden gelir.
     */
    public static function textsFor(Language $language): array
    {
        $defaultId = Language::where('is_default', true)->value('id');

        $defaults = static::where('language_id', $defaultId)->pluck('value', 'key')->all();
        $selected = static::where('language_id', $language->id)->pluck('value', 'key')->all();

        return array_replace($defaults, $selected);
    }
}
