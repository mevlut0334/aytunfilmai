<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Episode;
use App\Models\EpisodeUnlock;
use App\Models\PointTransaction;
use App\Models\Setting;
use App\Models\Viewer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EpisodeController extends Controller
{
    /**
     * Bölümü açar: puanı düşer ve video linklerini döndürür.
     * Her açılış ayrı ücretlendirilir.
     */
    public function open(Request $request, int $id): JsonResponse
    {
        // BelongsToApp sayesinde başka uygulamanın bölümü bulunmaz.
        $episode = Episode::with('videos.language')
            ->where('is_published', true)
            ->find($id);

        if (! $episode) {
            return $this->error('episode_not_found', 'Bölüm bulunamadı.', 404);
        }

        // Abonelik (Modül 11) gelene kadar premium bölümler kapalı.
        if ($episode->is_premium) {
            return $this->error('premium_required', 'Bu bölüm yalnızca abonelere açık.', 403);
        }

        $videos = $episode->videos
            ->filter(fn ($video) => $video->language?->is_active && $video->video_url)
            ->map(fn ($video) => [
                'language' => $video->language->code,
                'video_url' => $video->video_url,
                'duration_seconds' => $video->duration_seconds,
            ])
            ->values();

        if ($videos->isEmpty()) {
            return $this->error('video_not_found', 'Bu bölümün videosu yok.', 404);
        }

        $price = Setting::getInt(Setting::EPISODE_PRICE);
        $viewerId = $request->user()->id;

        // Aynı anda gelen iki istek bakiyeyi eksiye düşürmesin diye izleyici kilitlenir.
        $balance = DB::transaction(function () use ($viewerId, $episode, $price) {
            $viewer = Viewer::whereKey($viewerId)->lockForUpdate()->firstOrFail();
            $balance = $viewer->pointBalance();

            if ($balance < $price) {
                return null;
            }

            PointTransaction::create([
                'viewer_id' => $viewer->id,
                'amount' => -$price,
                'type' => PointTransaction::TYPE_UNLOCK,
            ]);

            EpisodeUnlock::create([
                'viewer_id' => $viewer->id,
                'episode_id' => $episode->id,
                'points_spent' => $price,
            ]);

            return $balance - $price;
        });

        if ($balance === null) {
            return $this->error('insufficient_points', 'Puanınız yetersiz.', 402);
        }

        return response()->json([
            'data' => [
                'videos' => $videos,
                'balance' => $balance,
            ],
        ]);
    }

    private function error(string $code, string $message, int $status): JsonResponse
    {
        return response()->json(['code' => $code, 'message' => $message], $status);
    }
}
