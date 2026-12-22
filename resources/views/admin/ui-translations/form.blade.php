@extends('layouts.panel')

@section('title', $key !== null ? 'Metni Düzenle' : 'Yeni Metin')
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
        .field input, .field textarea { width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; font-family: inherit; background: #fff; }
        .field input[readonly] { background: #f1f5f9; color: #6b7280; }
    </style>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <h1>{{ $key !== null ? 'Metni Düzenle' : 'Yeni Metin' }}</h1>

        <form method="POST" action="{{ $key !== null ? route('admin.ui-translations.update', $key) : route('admin.ui-translations.store') }}">
            @csrf
            @if ($key !== null)
                @method('PUT')
            @endif

            <div class="field">
                <label for="key">Anahtar</label>
                @if ($key !== null)
                    <input id="key" type="text" value="{{ $key }}" readonly>
                    <div class="muted">Anahtar oluşturulduktan sonra değiştirilemez.</div>
                @else
                    <input id="key" type="text" name="key" value="{{ old('key') }}" placeholder="my_list" maxlength="100" required>
                    <div class="muted">Küçük harf, rakam, nokta ve alt çizgi. Sonradan değiştirilemez.</div>
                @endif
            </div>

            @foreach ($languages as $language)
                <div class="field">
                    <label for="value_{{ $language->id }}">
                        {{ $language->name }} ({{ $language->code }})
                        @if ($language->is_default)
                            - varsayılan, zorunlu
                        @elseif (! $language->is_active)
                            - pasif
                        @endif
                    </label>
                    <textarea id="value_{{ $language->id }}" name="values[{{ $language->id }}]" rows="2" maxlength="5000"
                        @required($language->is_default)>{{ old("values.{$language->id}", $values[$language->id] ?? '') }}</textarea>
                </div>
            @endforeach

            <button type="submit" class="btn btn-create">{{ $key !== null ? 'Kaydet' : 'Ekle' }}</button>
            <a href="{{ route('admin.ui-translations.index') }}" class="btn btn-cancel">Vazgeç</a>
        </form>
    </div>
@endsection
