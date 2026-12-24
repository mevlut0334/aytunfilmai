@extends('layouts.panel')

@section('title', $episode ? 'Bölümü Düzenle' : 'Yeni Bölüm')
@section('panel_name', 'Süper Admin Paneli')

@section('content')
    <style>
        .btn { display: inline-block; padding: 8px 16px; border: 0; border-radius: 6px; cursor: pointer; font-size: 14px; text-decoration: none; }
        .btn-create { background: #D4A017; color: #0F172A; }
        .btn-cancel { background: #e5e7eb; color: #0F172A; margin-left: 8px; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .muted { color: #6b7280; font-size: 13px; margin-top: 4px; }
        .field { margin-bottom: 12px; max-width: 600px; }
        .field label { display: block; font-size: 14px; margin-bottom: 4px; }
        .field input, .field textarea, .field select { width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; font-family: inherit; background: #fff; }
        fieldset { border: 1px solid #e5e7eb; border-radius: 8px; padding: 16px; margin: 0 0 16px; min-width: 0; }
        legend { font-weight: 600; font-size: 14px; padding: 0 6px; }
    </style>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <h1>{{ $episode ? 'Bölümü Düzenle' : 'Yeni Bölüm' }}</h1>

        <form method="POST" action="{{ $episode ? route('admin.episodes.update', $episode) : route('admin.episodes.store', $season) }}">
            @csrf
            @if ($episode)
                @method('PUT')
            @endif

            <div class="field">
                <label for="number">Bölüm numarası</label>
                <input id="number" type="number" name="number" value="{{ old('number', $nextNumber) }}" min="1" max="999" required>
            </div>

            @if (! $episode && $openRequests->isNotEmpty())
                <div class="field">
                    <label for="content_request_id">Talep</label>
                    <select id="content_request_id" name="content_request_id">
                        <option value="">Talepsiz (kendi eklemem)</option>
                        @foreach ($openRequests as $openRequest)
                            <option value="{{ $openRequest->id }}" @selected(old('content_request_id') == $openRequest->id)>
                                #{{ $openRequest->id }} - {{ $openRequest->is_continuation ? 'Devam' : 'Yeni dizi' }}
                                - {{ $openRequest->episodes_count }} / {{ $openRequest->episode_count }} bölüm
                                - {{ \Illuminate\Support\Str::limit($openRequest->note, 60) }}
                            </option>
                        @endforeach
                    </select>
                    <div class="muted">Talep seçersen bölüm geliştiriciye "Onay bekliyor" olarak düşer. En az bir video linki gerekir.</div>
                </div>
            @endif

            @foreach ($languages as $language)
                @php
                    $translation = $values->get($language->id);
                    $video = $videos->get($language->id);
                @endphp

                <fieldset>
                    <legend>
                        {{ $language->name }} ({{ $language->code }})
                        @if ($language->is_default)
                            - varsayılan
                        @elseif (! $language->is_active)
                            - pasif
                        @endif
                    </legend>

                    <div class="field">
                        <label for="title_{{ $language->id }}">Başlık</label>
                        <input id="title_{{ $language->id }}" type="text" name="translations[{{ $language->id }}][title]"
                            value="{{ old("translations.{$language->id}.title", $translation?->title) }}" maxlength="255">
                    </div>

                    <div class="field">
                        <label for="description_{{ $language->id }}">Açıklama</label>
                        <textarea id="description_{{ $language->id }}" name="translations[{{ $language->id }}][description]"
                            rows="3" maxlength="5000">{{ old("translations.{$language->id}.description", $translation?->description) }}</textarea>
                    </div>

                    <div class="field">
                        <label for="cover_{{ $language->id }}">Kapak görseli linki</label>
                        <input id="cover_{{ $language->id }}" type="url" name="translations[{{ $language->id }}][cover_url]"
                            value="{{ old("translations.{$language->id}.cover_url", $translation?->cover_url) }}"
                            maxlength="2048" placeholder="https://...">
                    </div>

                    <div class="field">
                        <label for="poster_{{ $language->id }}">Afiş görseli linki</label>
                        <input id="poster_{{ $language->id }}" type="url" name="translations[{{ $language->id }}][poster_url]"
                            value="{{ old("translations.{$language->id}.poster_url", $translation?->poster_url) }}"
                            maxlength="2048" placeholder="https://...">
                    </div>

                    <div class="field">
                        <label for="video_{{ $language->id }}">Video linki (Bunny HLS)</label>
                        <input id="video_{{ $language->id }}" type="url" name="translations[{{ $language->id }}][video_url]"
                            value="{{ old("translations.{$language->id}.video_url", $video?->video_url) }}"
                            maxlength="2048" placeholder="https://.../playlist.m3u8">
                    </div>

                    <div class="field">
                        <label for="duration_{{ $language->id }}">Süre (dakika:saniye)</label>
                        <input id="duration_{{ $language->id }}" type="text" name="translations[{{ $language->id }}][duration]"
                            value="{{ old("translations.{$language->id}.duration", $durations->get($language->id)) }}"
                            placeholder="12:30">
                    </div>

                    @unless ($language->is_default)
                        <div class="muted">Boş bırakılan alanlar varsayılan dilden gösterilir.</div>
                    @endunless
                </fieldset>
            @endforeach

            <button type="submit" class="btn btn-create">{{ $episode ? 'Kaydet' : 'Ekle' }}</button>
            <a href="{{ route('admin.episodes.index', $season) }}" class="btn btn-cancel">Vazgeç</a>
        </form>
    </div>
@endsection
