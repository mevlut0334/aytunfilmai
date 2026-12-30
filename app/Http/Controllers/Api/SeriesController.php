<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Episode;
use App\Models\Language;
use App\Models\Season;
use App\Models\Series;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SeriesController extends Controller
{
    /**
     * Yayında bölümü olan diziler; en son eklenen en üstte, 20'şer sayfalı.
     * İstenirse kategoriye ve ada göre süzülür.
     */
    public function index(Request $request): JsonResponse
    {
        // Dili ResolveLanguage middleware'i belirler.
        $language = $request->attributes->get('language');

        $filters = $request->validate([
            'category' => ['nullable', 'integer'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $query = Series::with('translations')->published();

        if (! empty($filters['category'])) {
            $query->whereHas('categories', fn ($categories) => $categories->whereKey($filters['category']));
        }

        $search = $filters['search'] ?? '';

        if ($search !== '') {
            // Seçili dildeki ve varsayılan dildeki adlarda aranır.
            $languageIds = [
                $language->id,
                Language::where('is_default', true)->value('id'),
            ];

            // % ve _ işaretleri joker değil, düz harf sayılır.
            $like = '%'.addcslashes($search, '%_\\').'%';

            $query->whereHas('translations', fn ($translations) => $translations
                ->whereIn('language_id', $languageIds)
                ->where('title', 'like', $like));
        }

        $page = $query->orderByDesc('id')->paginate(20);

        $newIds = Series::newIds(collect($page->items())->pluck('id'));

        $data = [];

        /** @var Series $series */
        foreach ($page->items() as $series) {
            $data[] = [
                'id' => $series->id,
                'title' => $series->translated('title', $language),
                'poster_url' => $series->translated('poster_url', $language),
                'cover_url' => $series->translated('cover_url', $language),
                'is_new' => in_array($series->id, $newIds),
            ];
        }

        return response()->json([
            'language' => $language->code,
            'data' => $data,
            'current_page' => $page->currentPage(),
            'last_page' => $page->lastPage(),
        ]);
    }

    /**
     * Dizi detayı: yalnızca yayındaki bölümler ve onların sezonları döner.
     * Video linki burada verilmez.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $language = $request->attributes->get('language');

        // Başka uygulamanın ya da yayında olmayan dizi bulunamadı sayılır.
        $series = Series::with([
            'translations',
            'categories.translations',
            'seasons' => fn ($seasons) => $seasons->whereHas(
                'episodes',
                fn ($episodes) => $episodes->where('is_published', true)
            ),
            'seasons.translations',
            'seasons.episodes' => fn ($episodes) => $episodes->where('is_published', true),
            'seasons.episodes.translations',
            'seasons.episodes.videos',
        ])
            ->published()
            ->find($id);

        if (! $series) {
            return response()->json([
                'code' => 'series_not_found',
                'message' => 'Dizi bulunamadı.',
            ], 404);
        }

        $defaultId = Language::where('is_default', true)->value('id');

        $categories = [];

        /** @var Category $category */
        foreach ($series->categories as $category) {
            $categories[] = [
                'id' => $category->id,
                'name' => $category->translated('name', $language),
            ];
        }

        $seasons = [];

        /** @var Season $season */
        foreach ($series->seasons as $season) {
            $episodes = [];

            /** @var Episode $episode */
            foreach ($season->episodes as $episode) {
                // Süre, seçilen dildeki videodan; yoksa varsayılan dildekinden.
                $video = $episode->videos->firstWhere('language_id', $language->id)
                    ?? $episode->videos->firstWhere('language_id', $defaultId);

                $episodes[] = [
                    'id' => $episode->id,
                    'number' => $episode->number,
                    'title' => $episode->translated('title', $language),
                    'description' => $episode->translated('description', $language),
                    'poster_url' => $episode->translated('poster_url', $language),
                    'cover_url' => $episode->translated('cover_url', $language),
                    'is_premium' => $episode->is_premium,
                    'duration_seconds' => $video?->duration_seconds,
                ];
            }

            $seasons[] = [
                'id' => $season->id,
                'number' => $season->number,
                'title' => $season->translated('title', $language),
                'description' => $season->translated('description', $language),
                'poster_url' => $season->translated('poster_url', $language),
                'cover_url' => $season->translated('cover_url', $language),
                'episodes' => $episodes,
            ];
        }

        return response()->json([
            'language' => $language->code,
            'data' => [
                'id' => $series->id,
                'title' => $series->translated('title', $language),
                'description' => $series->translated('description', $language),
                'poster_url' => $series->translated('poster_url', $language),
                'cover_url' => $series->translated('cover_url', $language),
                'is_new' => Series::newIds([$series->id]) !== [],
                'categories' => $categories,
                'seasons' => $seasons,
            ],
        ]);
    }
}
