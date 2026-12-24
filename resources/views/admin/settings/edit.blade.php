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
        .field input { width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; }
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

            <button type="submit" class="btn">Kaydet</button>
        </form>
    </div>
@endsection
