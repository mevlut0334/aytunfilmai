@extends('layouts.panel')

@section('title', $series ? 'Diziyi Düzenle' : 'Yeni Dizi')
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
        .field select:disabled { background: #f1f5f9; color: #6b7280; }
        fieldset { border: 1px solid #e5e7eb; border-radius: 8px; padding: 16px; margin: 0 0 16px; min-width: 0; }
        legend { font-weight: 600; font-size: 14px; padding: 0 6px; }
        .checks { display: flex; flex-wrap: wrap; gap: 10px 20px; }
        .check { display: flex; align-items: center; gap: 6px; font-size: 14px; cursor: pointer; }
        .check[hidden] { display: none; }
    </style>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <h1>{{ $series ? 'Diziyi Düzenle (ID: '.$series->id.')' : 'Yeni Dizi' }}</h1>

        <form method="POST" action="{{ $series ? route('admin.series.update', $series) : route('admin.series.store') }}">
            @csrf
            @if ($series)
                @method('PUT')
            @endif

            <div class="field">
                <label for="app_id">Uygulama</label>
                <select id="app_id" name="app_id" required @disabled($series)>
                    <option value="">Seçin</option>
                    @foreach ($apps as $app)
                        <option value="{{ $app->id }}" @selected((int) old('app_id', $appId) === $app->id)>{{ $app->name }}</option>
                    @endforeach
                </select>
                <div class="muted">
                    {{ $series ? 'Dizinin uygulaması değiştirilemez.' : 'Sonradan değiştirilemez.' }}
                </div>
            </div>

            <fieldset>
                <legend>Kategoriler</legend>

                @php($defaultLanguage = $languages->firstWhere('is_default', true))
                @php($checked = session()->hasOldInput() ? old('categories', []) : $selectedCategories)

                <div class="checks">
                    @foreach ($categories as $category)
                        <label class="check" data-app="{{ $category->app_id }}">
                            <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                                @checked(in_array($category->id, $checked))>
                            {{ $category->translations->firstWhere('language_id', $defaultLanguage?->id)?->name ?? 'Kategori #'.$category->id }}
                        </label>
                    @endforeach
                </div>

                <div class="muted" id="no-categories" hidden></div>
            </fieldset>

            @foreach ($languages as $language)
                @php($translation = $values->get($language->id))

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
                        <label for="title_{{ $language->id }}">Başlık{{ $language->is_default ? ' (zorunlu)' : '' }}</label>
                        <input id="title_{{ $language->id }}" type="text" name="translations[{{ $language->id }}][title]"
                            value="{{ old("translations.{$language->id}.title", $translation?->title) }}"
                            maxlength="255" @required($language->is_default)>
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

                    @unless ($language->is_default)
                        <div class="muted">Boş bırakılan alanlar varsayılan dilden gösterilir.</div>
                    @endunless
                </fieldset>
            @endforeach

            <button type="submit" class="btn btn-create">{{ $series ? 'Kaydet' : 'Ekle' }}</button>
            <a href="{{ route('admin.series.index') }}" class="btn btn-cancel">Vazgeç</a>
        </form>
    </div>

    <script>
        const appSelect = document.getElementById('app_id');
        const emptyNote = document.getElementById('no-categories');

        // Yalnızca seçili uygulamanın kategorileri gösterilir ve gönderilir.
        function filterCategories() {
            let visible = 0;

            document.querySelectorAll('.check').forEach((label) => {
                const show = label.dataset.app === appSelect.value;
                label.hidden = !show;
                label.querySelector('input').disabled = !show;
                if (show) visible++;
            });

            emptyNote.hidden = visible > 0;
            emptyNote.textContent = appSelect.value
                ? 'Bu uygulamada henüz kategori yok.'
                : 'Kategorileri görmek için önce uygulama seçin.';
        }

        appSelect.addEventListener('change', filterCategories);
        filterCategories();
    </script>
@endsection
