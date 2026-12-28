<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EpisodeUnlock;
use App\Models\Viewer;
use App\Models\ViewerListItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ViewerAuthController extends Controller
{
    /**
     * Misafir kaydını hesaba yükseltir. Token aynı kalır.
     */
    public function register(Request $request): JsonResponse
    {
        $viewer = $request->user();

        if (! $viewer->isGuest()) {
            return $this->error('already_signed_in', 'Zaten giriş yapılmış.', 409);
        }

        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:72'],
        ]);

        $email = Str::lower($data['email']);

        // Sorgu BelongsToApp sayesinde yalnızca bu uygulamaya bakar.
        if (Viewer::where('email', $email)->exists()) {
            return $this->error('email_taken', 'Bu e-posta zaten kayıtlı.', 422);
        }

        $viewer->email = $email;
        $viewer->password = $data['password'];
        $viewer->save();

        return response()->json(['data' => ['viewer' => $this->present($viewer)]]);
    }

    /**
     * Mevcut hesaba giriş: diğer cihazın oturumu kapanır, misafirin puanı
     * ve listesi hesaba taşınır, misafir kaydı silinir.
     */
    public function login(Request $request): JsonResponse
    {
        $guest = $request->user();

        if (! $guest->isGuest()) {
            return $this->error('already_signed_in', 'Zaten giriş yapılmış.', 409);
        }

        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:72'],
        ]);

        $account = Viewer::where('email', Str::lower($data['email']))->first();

        if (! $account || ! Hash::check($data['password'], $account->password)) {
            return $this->error('invalid_credentials', 'E-posta ya da şifre hatalı.', 422);
        }

        $token = DB::transaction(function () use ($account, $guest) {
            $account->tokens()->delete();
            $account->update([
                'device_id' => $guest->device_id,
                'language_id' => $account->language_id ?? $guest->language_id,
            ]);

            // Misafir silinmeden önce taşınmalı, yoksa kayıtlar da silinir.
            $guest->pointTransactions()->update(['viewer_id' => $account->id]);
            EpisodeUnlock::where('viewer_id', $guest->id)->update(['viewer_id' => $account->id]);

            // Hesabın listesinde zaten olan diziler taşınmaz.
            ViewerListItem::where('viewer_id', $guest->id)
                ->whereNotIn('series_id', ViewerListItem::where('viewer_id', $account->id)->pluck('series_id'))
                ->update(['viewer_id' => $account->id]);

            $guest->tokens()->delete();
            $guest->delete();

            return $account->createToken('mobile')->plainTextToken;
        });

        return response()->json([
            'data' => [
                'token' => $token,
                'viewer' => $this->present($account),
            ],
        ]);
    }

    public function logout(Request $request): Response
    {
        $request->user()->tokens()->delete();

        return response()->noContent();
    }

    public function destroy(Request $request): Response
    {
        $viewer = $request->user();

        DB::transaction(function () use ($viewer) {
            $viewer->tokens()->delete();
            $viewer->delete();
        });

        return response()->noContent();
    }

    private function present(Viewer $viewer): array
    {
        $language = $viewer->language;

        return [
            'is_guest' => $viewer->isGuest(),
            'email' => $viewer->email,
            'language' => $language?->is_active ? $language->code : null,
        ];
    }

    private function error(string $code, string $message, int $status): JsonResponse
    {
        return response()->json(['code' => $code, 'message' => $message], $status);
    }
}
