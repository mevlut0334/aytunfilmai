@extends('layouts.panel')

@section('title', 'Mağaza Ayarları')
@section('panel_name', 'Süper Admin Paneli')

@section('content')
    <style>
        .field { margin-bottom: 16px; }
        .field label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; }
        .field input, .field textarea { width: 100%; max-width: 560px; box-sizing: border-box; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; }
        .field textarea { font-family: monospace; }
        .btn { display: inline-block; padding: 8px 16px; border: 0; border-radius: 6px; cursor: pointer; font-size: 13px; text-decoration: none; }
        .btn-save { background: #D4A017; color: #0F172A; }
        .btn-back { background: #e5e7eb; color: #0F172A; }
        .success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .muted { color: #6b7280; font-size: 13px; }
    </style>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <h1>Mağaza Ayarları</h1>
        <p class="muted">{{ $app->name }}. Abonelik doğrulaması için mağaza bilgileri. Kullanılmayan platformun alanları boş bırakılabilir.</p>

        <form method="POST" action="{{ route('admin.store-settings.update', $app) }}">
            @csrf
            @method('PUT')

            <h2>Android (Google Play)</h2>

            <div class="field">
                <label for="android_package_name">Paket adı</label>
                <input type="text" id="android_package_name" name="android_package_name" maxlength="255"
                    placeholder="com.firma.uygulama"
                    value="{{ old('android_package_name', $credential?->android_package_name) }}">
            </div>

            <h2>iOS (App Store)</h2>

            <div class="field">
                <label for="ios_bundle_id">Bundle ID</label>
                <input type="text" id="ios_bundle_id" name="ios_bundle_id" maxlength="255"
                    placeholder="com.firma.uygulama"
                    value="{{ old('ios_bundle_id', $credential?->ios_bundle_id) }}">
            </div>

            <div class="field">
                <label for="ios_issuer_id">Issuer ID</label>
                <input type="text" id="ios_issuer_id" name="ios_issuer_id" maxlength="100"
                    placeholder="xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx"
                    value="{{ old('ios_issuer_id', $credential?->ios_issuer_id) }}">
            </div>

            <div class="field">
                <label for="ios_key_id">Key ID</label>
                <input type="text" id="ios_key_id" name="ios_key_id" maxlength="10"
                    placeholder="XXXXXXXXXX"
                    value="{{ old('ios_key_id', $credential?->ios_key_id) }}">
            </div>

            <div class="field">
                <label for="ios_private_key">.p8 anahtarının içeriği</label>
                <textarea id="ios_private_key" name="ios_private_key" rows="7"
                    placeholder="-----BEGIN PRIVATE KEY-----"></textarea>
                @if ($credential?->getRawOriginal('ios_private_key'))
                    <p class="muted">Kayıtlı bir anahtar var. Değiştirmeyecekseniz boş bırakın.</p>
                @else
                    <p class="muted">Henüz anahtar kaydedilmedi.</p>
                @endif
            </div>

            <button type="submit" class="btn btn-save">Kaydet</button>
            <a href="{{ route('admin.apps.index') }}" class="btn btn-back">Uygulamalara dön</a>
        </form>
    </div>
@endsection
