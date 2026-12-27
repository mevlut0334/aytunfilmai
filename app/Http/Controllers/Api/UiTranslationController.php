<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UiTranslation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UiTranslationController extends Controller
{
    /**
     * Seçilen dilin arayüz metinleri; eksik olanlar varsayılan dilden gelir.
     */
    public function index(Request $request): JsonResponse
    {
        // Dili ResolveLanguage middleware'i belirler.
        $language = $request->attributes->get('language');

        return response()->json([
            'language' => $language->code,
            // Hiç metin yoksa da JSON'da liste değil nesne dönsün.
            'data' => (object) UiTranslation::textsFor($language),
        ]);
    }
}
