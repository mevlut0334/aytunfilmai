<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HomeSection;
use App\Models\Series;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Uygulamanın ana sayfa satırları. Yalnızca yayında bölümü olan diziler döner.
     */
    public function index(Request $request): JsonResponse
    {
        // Dili ResolveLanguage middleware'i belirler.
        $language = $request->attributes->get('language');

        // Uygulama filtresini BelongsToApp kendiliğinden uygular.
        $sections = HomeSection::with([
            'translations',
            'items' => fn ($query) => $query->whereHas(
                'series.seasons.episodes',
                fn ($episodes) => $episodes->where('is_published', true)
            ),
            'items.series.translations',
        ])
            ->orderBy('position')
            ->orderBy('id')
            ->get();

        $newIds = Series::newIds(
            $sections->flatMap(fn ($section) => $section->items->pluck('series_id'))->unique()
        );

        $data = [];

        /** @var HomeSection $section */
        foreach ($sections as $section) {
            // Gösterilecek dizisi kalmayan satır döndürülmez.
            if ($section->items->isEmpty()) {
                continue;
            }

            $list = [];

            foreach ($section->items as $item) {
                /** @var Series $series */
                $series = $item->series;

                $list[] = [
                    'id' => $series->id,
                    'title' => $series->translated('title', $language),
                    'poster_url' => $series->translated('poster_url', $language),
                    'cover_url' => $series->translated('cover_url', $language),
                    'is_new' => in_array($series->id, $newIds),
                ];
            }

            $data[] = [
                'id' => $section->id,
                'title' => $section->translated('title', $language),
                'series' => $list,
            ];
        }

        return response()->json([
            'language' => $language->code,
            'data' => $data,
        ]);
    }
}
