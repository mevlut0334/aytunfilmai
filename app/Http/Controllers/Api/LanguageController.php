<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\JsonResponse;

class LanguageController extends Controller
{
    /**
     * Uygulamada seçilebilecek (aktif) diller; varsayılan dil en üstte.
     */
    public function index(): JsonResponse
    {
        $languages = Language::where('is_active', true)
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->get()
            ->map(fn ($language) => [
                'code' => $language->code,
                'name' => $language->name,
                'is_default' => $language->is_default,
            ]);

        return response()->json(['data' => $languages]);
    }
}
