<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Viewer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ViewerController extends Controller
{
    /**
     * Cihaz kimliğiyle misafir kaydını bulur ya da açar ve token döndürür.
     * Hesaba yükselmiş (e-postalı) kayıtlara bu yolla girilemez.
     */
    public function guest(Request $request): JsonResponse
    {
        $data = $request->validate([
            'device_id' => ['required', 'string', 'min:16', 'max:100'],
        ]);

        $viewer = Viewer::where('device_id', $data['device_id'])
            ->whereNull('email')
            ->first()
            ?? Viewer::create(['device_id' => $data['device_id']]);

        // Token tablosunda eski kayıtlar birikmesin.
        $viewer->tokens()->delete();

        return response()->json([
            'data' => [
                'token' => $viewer->createToken('mobile')->plainTextToken,
                'viewer' => $this->present($viewer),
            ],
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json(['data' => $this->present($request->user())]);
    }

    public function updateLanguage(Request $request): JsonResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20'],
        ]);

        $language = Language::where('code', $data['code'])
            ->where('is_active', true)
            ->first();

        if (! $language) {
            return response()->json([
                'code' => 'language_not_found',
                'message' => 'Dil bulunamadı.',
            ], 422);
        }

        $viewer = $request->user();
        $viewer->update(['language_id' => $language->id]);

        return response()->json(['data' => $this->present($viewer)]);
    }

    private function present(Viewer $viewer): array
    {
        // Sonradan pasife alınan dil, tercih edilmemiş gibi döner.
        $language = $viewer->language;

        return [
            'is_guest' => $viewer->isGuest(),
            'email' => $viewer->email,
            'language' => $language?->is_active ? $language->code : null,
        ];
    }
}
