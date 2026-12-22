<?php

namespace App\Models\Concerns;

use App\Models\Language;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait HasTranslations
{
    /**
     * Kaydın dil bazlı çevirileri. Her model kendi çeviri modelini belirtir.
     */
    abstract public function translations(): HasMany;

    /**
     * İstenen dildeki alanı döndürür; boşsa varsayılan dildekini verir.
     */
    public function translated(string $field, Language $language): ?string
    {
        $value = $this->translations->firstWhere('language_id', $language->id)?->{$field};

        if (filled($value)) {
            return $value;
        }

        $defaultId = Language::where('is_default', true)->value('id');

        return $this->translations->firstWhere('language_id', $defaultId)?->{$field};
    }
}
