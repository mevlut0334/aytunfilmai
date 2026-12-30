<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Series;
use App\Models\ViewerListItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ViewerListController extends Controller
{
    /**
     * İzleyicinin listesi; en son eklenen en üstte, 20'şer sayfalı.
     * Yayından kalkan dizi gösterilmez ama liste kaydı silinmez.
     */
    public function index(Request $request): JsonResponse
    {
        // Dili ResolveLanguage middleware'i belirler.
        $language = $request->attributes->get('language');

        $page = Series::with('translations')
            ->published()
            ->join('viewer_list_items', 'viewer_list_items.series_id', '=', 'series.id')
            ->where('viewer_list_items.viewer_id', $request->user()->id)
            ->select('series.*')
            ->orderByDesc('viewer_list_items.id')
            ->paginate(20);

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
     * Dizinin izleyicinin listesinde olup olmadığını döner.
     */
    public function show(Request $request, int $seriesId): JsonResponse
    {
        $inList = ViewerListItem::where('viewer_id', $request->user()->id)
            ->where('series_id', $seriesId)
            ->exists();

        return response()->json(['data' => ['in_list' => $inList]]);
    }

    /**
     * Diziyi listeye ekler; zaten listedeyse ikinci kayıt açılmaz.
     */
    public function store(Request $request, int $seriesId): JsonResponse
    {
        // Başka uygulamanın ya da yayında olmayan dizi bulunamadı sayılır.
        $series = Series::published()->find($seriesId);

        if (! $series) {
            return response()->json([
                'code' => 'series_not_found',
                'message' => 'Dizi bulunamadı.',
            ], 404);
        }

        ViewerListItem::firstOrCreate([
            'viewer_id' => $request->user()->id,
            'series_id' => $series->id,
        ]);

        return response()->json(['data' => ['in_list' => true]]);
    }

    /**
     * Diziyi listeden çıkarır; listede yoksa da başarılı döner.
     */
    public function destroy(Request $request, int $seriesId): JsonResponse
    {
        ViewerListItem::where('viewer_id', $request->user()->id)
            ->where('series_id', $seriesId)
            ->delete();

        return response()->json(['data' => ['in_list' => false]]);
    }
}
