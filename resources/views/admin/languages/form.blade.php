@extends('layouts.panel')

@section('title', $language->exists ? 'Dili Düzenle' : 'Yeni Dil')
@section('panel_name', 'Süper Admin Paneli')

@section('content')
    <style>
        .btn { display: inline-block; padding: 8px 16px; border: 0; border-radius: 6px; cursor: pointer; font-size: 14px; text-decoration: none; }
        .btn-create { background: #D4A017; color: #0F172A; }
        .btn-cancel { background: #e5e7eb; color: #0F172A; margin-left: 8px; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .muted { color: #6b7280; font-size: 13px; margin-top: 4px; }
        .field { margin-bottom: 12px; max-width: 400px; }
        .field label { display: block; font-size: 14px; margin-bottom: 4px; }
        .field input { width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; background: #fff; }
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
        <h1>{{ $language->exists ? 'Dili Düzenle' : 'Yeni Dil' }}</h1>

        <form method="POST" action="{{ $language->exists ? route('admin.languages.update', $language) : route('admin.languages.store') }}">
            @csrf
            @if ($language->exists)
                @method('PUT')
            @endif

            <div class="field">
                <label for="name">Dil adı</label>
                <input id="name" type="text" name="name" value="{{ old('name', $language->name) }}" placeholder="English" required>
            </div>

            <div class="field">
                <label for="code">Dil kodu</label>
                @if ($language->exists)
                    <input id="code" type="text" value="{{ $language->code }}" readonly>
                    <div class="muted">Dil kodu oluşturulduktan sonra değiştirilemez.</div>
                @else
                    <input id="code" type="text" name="code" value="{{ old('code') }}" placeholder="en" maxlength="10" required>
                    <div class="muted">Örnek: tr, en, de, pt-BR. Sonradan değiştirilemez.</div>
                @endif
            </div>

            <button type="submit" class="btn btn-create">{{ $language->exists ? 'Kaydet' : 'Ekle' }}</button>
            <a href="{{ route('admin.languages.index') }}" class="btn btn-cancel">Vazgeç</a>
        </form>
    </div>
@endsection
