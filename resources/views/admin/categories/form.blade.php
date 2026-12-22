@extends('layouts.panel')

@section('title', $category ? 'Kategoriyi Düzenle' : 'Yeni Kategori')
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
        .field input, .field select { width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; font-family: inherit; background: #fff; }
        .field select:disabled { background: #f1f5f9; color: #6b7280; }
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
        <h1>{{ $category ? 'Kategoriyi Düzenle (ID: '.$category->id.')' : 'Yeni Kategori' }}</h1>

        <form method="POST" action="{{ $category ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
            @csrf
            @if ($category)
                @method('PUT')
            @endif

            <div class="field">
                <label for="app_id">Uygulama</label>
                <select id="app_id" name="app_id" required @disabled($category)>
                    <option value="">Seçin</option>
                    @foreach ($apps as $app)
                        <option value="{{ $app->id }}" @selected((int) old('app_id', $appId) === $app->id)>{{ $app->name }}</option>
                    @endforeach
                </select>
                <div class="muted">
                    {{ $category ? 'Kategorinin uygulaması değiştirilemez.' : 'Sonradan değiştirilemez.' }}
                </div>
            </div>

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
                        <label for="name_{{ $language->id }}">Kategori adı{{ $language->is_default ? ' (zorunlu)' : '' }}</label>
                        <input id="name_{{ $language->id }}" type="text" name="translations[{{ $language->id }}][name]"
                            value="{{ old("translations.{$language->id}.name", $translation?->name) }}"
                            maxlength="255" @required($language->is_default)>
                    </div>

                    @unless ($language->is_default)
                        <div class="muted">Boş bırakılırsa varsayılan dildeki ad gösterilir.</div>
                    @endunless
                </fieldset>
            @endforeach

            <button type="submit" class="btn btn-create">{{ $category ? 'Kaydet' : 'Ekle' }}</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-cancel">Vazgeç</a>
        </form>
    </div>
@endsection
