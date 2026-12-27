<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Slide;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SlideController extends Controller
{
    /**
     * Uygulamanın slaytları. Görsel seçilen dilde yoksa varsayılan dildeki döner.
     */
    public function index(Request $request): JsonResponse
    {
        // Dili ResolveLanguage middleware'i belirler.
        $language = $request->attributes->get('language');

        // Uygulama filtresini BelongsToApp kendiliğinden uygular.
        $slides = Slide::with('translations')
            ->orderBy('position')
            ->orderBy('id')
            ->get();

        $data = [];

        /** @var Slide $slide */
        foreach ($slides as $slide) {
            $imageUrl = $slide->translated('image_url', $language);

            // Hiç görseli olmayan slayt döndürülmez.
            if (blank($imageUrl)) {
                continue;
            }

            $data[] = [
                'id' => $slide->id,
                'link_url' => $slide->link_url,
                'image_url' => $imageUrl,
            ];
        }

        return response()->json([
            'language' => $language->code,
            'data' => $data,
        ]);
    }
}
