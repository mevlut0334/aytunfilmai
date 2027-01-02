<?php

namespace App\Support;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GooglePlay
{
    private const API = 'https://androidpublisher.googleapis.com/androidpublisher/v3/applications';

    private const SCOPE = 'https://www.googleapis.com/auth/androidpublisher';

    public static function subscription(string $package, string $token): array
    {
        $url = self::API.'/'.rawurlencode($package)
            .'/purchases/subscriptionsv2/tokens/'.rawurlencode($token);

        return self::client()->get($url)->throw()->json();
    }

    public static function acknowledge(string $package, string $productId, string $token): void
    {
        $url = self::API.'/'.rawurlencode($package)
            .'/purchases/subscriptions/'.rawurlencode($productId)
            .'/tokens/'.rawurlencode($token).':acknowledge';

        self::client()->withBody('{}', 'application/json')->post($url)->throw();
    }

    private static function client(): PendingRequest
    {
        return Http::withToken(self::accessToken())->acceptJson()->timeout(15);
    }

    // Servis hesabı anahtarıyla Google'dan erişim anahtarı alır, 50 dakika saklar.
    private static function accessToken(): string
    {
        return Cache::remember('google_play_access_token', 3000, function () {
            $path = config('services.google_play.credentials');

            if (! $path || ! is_readable($path)) {
                throw new RuntimeException('Google Play anahtar dosyası okunamıyor.');
            }

            $key = json_decode(file_get_contents($path), true);

            if (! isset($key['client_email'], $key['private_key'], $key['token_uri'])) {
                throw new RuntimeException('Google Play anahtar dosyası geçersiz.');
            }

            $now = time();

            $unsigned = self::encode(['alg' => 'RS256', 'typ' => 'JWT']).'.'.self::encode([
                'iss' => $key['client_email'],
                'scope' => self::SCOPE,
                'aud' => $key['token_uri'],
                'iat' => $now,
                'exp' => $now + 3600,
            ]);

            if (! openssl_sign($unsigned, $signature, $key['private_key'], OPENSSL_ALGO_SHA256)) {
                throw new RuntimeException('Google Play isteği imzalanamadı.');
            }

            $response = Http::asForm()->timeout(15)->post($key['token_uri'], [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $unsigned.'.'.self::base64Url($signature),
            ]);

            // Anahtar sorunu, "geçersiz satın alma" sanılmasın.
            if ($response->failed() || ! $response->json('access_token')) {
                throw new ConnectionException('Google erişim anahtarı alınamadı: '.$response->status());
            }

            return $response->json('access_token');
        });
    }

    private static function encode(array $data): string
    {
        return self::base64Url(json_encode($data));
    }

    private static function base64Url(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
