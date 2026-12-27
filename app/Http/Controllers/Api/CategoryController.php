<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Uygulamanın kategorileri. Yalnızca yayında dizisi olanlar döner.
     */
    public function index(Request $request): JsonResponse
    {
        // Dili ResolveLanguage middleware'i belirler.
        $language = $request->attributes->get('language');

        // Uygulama filtresini BelongsToApp kendiliğinden uygular.
        $categories = Category::with('translations')
            ->whereHas('series', fn ($series) => $series->published())
            ->get();

        $data = [];

        /** @var Category $category */
        foreach ($categories as $category) {
            $data[] = [
                'id' => $category->id,
                'name' => $category->translated('name', $language),
            ];
        }

        // Seçilen dildeki ada göre sıralanır.
        $data = collect($data)->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)->values();

        return response()->json([
            'language' => $language->code,
            'data' => $data,
        ]);
    }
}
