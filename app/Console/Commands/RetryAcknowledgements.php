<?php

namespace App\Console\Commands;

use App\Models\AppStoreCredential;
use App\Models\Subscription;
use App\Support\GooglePlay;
use Carbon\Carbon;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;

#[Signature('subscriptions:acknowledge')]
#[Description('Google onayı eksik kalan abonelikleri tekrar onaylar')]
class RetryAcknowledgements extends Command
{
    public function handle(): int
    {
        // Google onaysız satın almayı 3 gün sonra iade eder; daha eskiler denenmez.
        $subscriptions = Subscription::where('platform', Subscription::PLATFORM_ANDROID)
            ->whereNull('acknowledged_at')
            ->whereIn('status', [
                Subscription::STATUS_ACTIVE,
                Subscription::STATUS_CANCELED,
                Subscription::STATUS_PENDING,
            ])
            ->where('created_at', '>', now()->subDays(4))
            ->get();

        $done = 0;
        $failed = 0;

        foreach ($subscriptions as $subscription) {
            $package = AppStoreCredential::where('app_id', $subscription->app_id)
                ->value('android_package_name');

            if (! $package) {
                $failed++;

                continue;
            }

            try {
                if ($this->acknowledge($subscription, $package)) {
                    $done++;
                }
            } catch (RequestException|ConnectionException $e) {
                report($e);
                $failed++;
            }
        }

        $this->info("İncelenen: {$subscriptions->count()}, onaylanan: {$done}, başarısız: {$failed}");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function acknowledge(Subscription $subscription, string $package): bool
    {
        $purchase = GooglePlay::subscription($package, $subscription->purchase_token);
        $item = $purchase['lineItems'][0] ?? null;

        $status = match ($purchase['subscriptionState'] ?? '') {
            'SUBSCRIPTION_STATE_ACTIVE',
            'SUBSCRIPTION_STATE_IN_GRACE_PERIOD' => Subscription::STATUS_ACTIVE,
            'SUBSCRIPTION_STATE_CANCELED' => Subscription::STATUS_CANCELED,
            default => null,
        };

        // Ödeme henüz alınmamış ya da abonelik bitmiş; onaylanacak bir şey yok.
        if (! $item || ! $status) {
            return false;
        }

        if (($purchase['acknowledgementState'] ?? '') === 'ACKNOWLEDGEMENT_STATE_PENDING') {
            GooglePlay::acknowledge($package, $item['productId'], $subscription->purchase_token);
        }

        $subscription->update([
            'status' => $status,
            'expires_at' => isset($item['expiryTime'])
                ? Carbon::parse($item['expiryTime'])->setTimezone(config('app.timezone'))
                : $subscription->expires_at,
            'verified_at' => now(),
            'acknowledged_at' => now(),
        ]);

        return true;
    }
}
