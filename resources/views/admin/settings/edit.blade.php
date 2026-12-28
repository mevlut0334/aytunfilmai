@extends('layouts.panel')

@section('title', 'Ayarlar')
@section('panel_name', 'Süper Admin Paneli')

@section('content')
    <style>
        .success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .muted { color: #6b7280; font-size: 13px; margin: 4px 0 0; }
        .field { margin-bottom: 16px; max-width: 600px; }
        .field label { display: block; font-size: 14px; margin-bottom: 4px; }
        .field input { width: 100%; box-sizing: border-box; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; }
        .btn { padding: 8px 16px; border: 0; border-radius: 6px; background: #D4A017; color: #0F172A; cursor: pointer; font-size: 13px; }
    </style>

    @if (session('status'))
        <div class="success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <h1>Ayarlar</h1>

        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="purchase_url">Satın alma linki</label>
                <input id="purchase_url" type="url" name="purchase_url" maxlength="2000" placeholder="https://..." value="{{ old('purchase_url', $purchaseUrl) }}">
                <p class="muted">Geliştirici panelindeki "Bölüm satın al" butonu bu adrese gider. Boş bırakılırsa link kaldırılır.</p>
            </div>

            <div class="field">
                <label for="episode_price">Bölüm bedeli (puan)</label>
                <input id="episode_price" type="number" name="episode_price" min="1" max="10000" required value="{{ old('episode_price', $episodePrice) }}">
                <p class="muted">İzleyici bir serbest bölümü her açtığında bu kadar puan düşer.</p>
            </div>

            <div class="field">
                <label for="ad_reward_points">Reklam başına puan</label>
                <input id="ad_reward_points" type="number" name="ad_reward_points" min="1" max="10000" required value="{{ old('ad_reward_points', $adRewardPoints) }}">
                <p class="muted">İzlenen her ödüllü reklam için verilen puan.</p>
            </div>

            <div class="field">
                <label for="ad_cooldown_seconds">İki reklam arası bekleme (saniye)</label>
                <input id="ad_cooldown_seconds" type="number" name="ad_cooldown_seconds" min="0" max="3600" required value="{{ old('ad_cooldown_seconds', $adCooldownSeconds) }}">
            </div>

            <div class="field">
                <label for="ad_daily_limit">Günlük reklam tavanı</label>
                <input id="ad_daily_limit" type="number" name="ad_daily_limit" min="0" max="1000" required value="{{ old('ad_daily_limit', $adDailyLimit) }}">
                <p class="muted">0 yazılırsa reklamla puan kazanma kapanır.</p>
            </div>

            <div class="field">
                <label for="new_badge_days">"Yeni eklendi" etiket süresi (gün)</label>
                <input id="new_badge_days" type="number" name="new_badge_days" min="0" max="365" required value="{{ old('new_badge_days', $newBadgeDays) }}">
                <p class="muted">Yeni bölüm gelen dizide etiket bu kadar gün görünür. 0 yazılırsa etiket gösterilmez.</p>
            </div>

            <button type="submit" class="btn">Kaydet</button>
        </form>
    </div>
@endsection
