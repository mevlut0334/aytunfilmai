@extends('layouts.panel')

@section('title', $app ? 'Uygulamayı Düzenle' : 'Yeni Uygulama')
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
        .field input, .field select { width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; background: #fff; }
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
        <h1>{{ $app ? 'Uygulamayı Düzenle' : 'Yeni Uygulama' }}</h1>

        <form method="POST" action="{{ $app ? route('admin.apps.update', $app) : route('admin.apps.store') }}">
            @csrf
            @if ($app)
                @method('PUT')
            @endif

            <div class="field">
                <label for="name">Uygulama adı</label>
                <input id="name" type="text" name="name" value="{{ old('name', $app?->name) }}" required>
            </div>

            <div class="field">
                <label for="slug">Slug</label>
                @if ($app)
                    <input id="slug" type="text" value="{{ $app->slug }}" readonly>
                    <div class="muted">Slug oluşturulduktan sonra değiştirilemez.</div>
                @else
                    <input id="slug" type="text" name="slug" value="{{ old('slug') }}" placeholder="test-app" required>
                    <div class="muted">Yalnızca küçük harf, rakam ve tire. Sonradan değiştirilemez.</div>
                @endif
            </div>

            <div class="field">
                <label for="developer_id">Geliştirici</label>
                <select id="developer_id" name="developer_id" required>
                    <option value="">Seçin</option>
                    @foreach ($developers as $developer)
                        <option value="{{ $developer->id }}"
                            @selected(old('developer_id', $app?->developer_id) == $developer->id)>
                            {{ $developer->name }} ({{ $developer->email }})@unless ($developer->isApproved()) - onaylı değil @endunless
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-create">{{ $app ? 'Kaydet' : 'Ekle' }}</button>
            <a href="{{ route('admin.apps.index') }}" class="btn btn-cancel">Vazgeç</a>
        </form>
    </div>
@endsection
