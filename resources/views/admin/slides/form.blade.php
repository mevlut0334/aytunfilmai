@extends('layouts.panel')

@section('title', $slide ? 'Slaytı Düzenle' : 'Yeni Slayt')
@section('panel_name', 'Süper Admin Paneli')

@section('content')
    <style>
        .field { margin-bottom: 16px; }
        .field label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; }
        .field input { width: 100%; max-width: 460px; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; }
        .btn { display: inline-block; padding: 8px 16px; border: 0; border-radius: 6px; cursor: pointer; font-size: 13px; text-decoration: none; }
        .btn-save { background: #D4A017; color: #0F172A; }
        .btn-back { background: #e5e7eb; color: #0F172A; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .muted { color: #6b7280; font-size: 13px; }
    </style>

    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <div class="card">
        <h1>{{ $slide ? 'Slaytı Düzenle' : 'Yeni Slayt' }}</h1>
        <p class="muted">{{ $app->name }}</p>

        <form method="POST"
            action="{{ $slide ? route('admin.slides.update', [$app, $slide]) : route('admin.slides.store', $app) }}">
            @csrf

            @if ($slide)
                @method('PUT')
            @endif

            <div class="field">
                <label for="link_url">Slayt linki <span class="muted">zorunlu, tüm dillerde aynı</span></label>
                <input type="url" id="link_url" name="link_url" value="{{ old('link_url', $slide?->link_url) }}"
                    maxlength="2048" placeholder="https://..." required>
            </div>

            @foreach ($languages as $language)
                <div class="field">
                    <label for="image-{{ $language->id }}">
                        Görsel linki ({{ $language->name }})
                        @if ($language->is_default)
                            <span class="muted">zorunlu</span>
                        @endif
                    </label>
                    <input type="url" id="image-{{ $language->id }}" name="translations[{{ $language->id }}][image_url]"
                        value="{{ old("translations.{$language->id}.image_url", $values->get($language->id)?->image_url) }}"
                        maxlength="2048" placeholder="https://..." @required($language->is_default)>
                </div>
            @endforeach

            <button type="submit" class="btn btn-save">Kaydet</button>
            <a href="{{ route('admin.slides.index', $app) }}" class="btn btn-back">Vazgeç</a>
        </form>
    </div>
@endsection
