@extends('layouts.panel')

@section('title', 'Reklam Ayarları')
@section('panel_name', 'Süper Admin Paneli')

@section('content')
    <style>
        .field { margin-bottom: 16px; }
        .field label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; }
        .field input { width: 100%; max-width: 460px; box-sizing: border-box; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; }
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
        <h1>Reklam Ayarları</h1>
        <p class="muted">{{ $app->name }}. AdMob'daki ödüllü reklam birimi kimliklerini girin. Boş bırakılan platformda reklam gösterilmez.</p>

        <form method="POST" action="{{ route('admin.ad-settings.update', $app) }}">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="android_rewarded_unit_id">Android ödüllü reklam birimi kimliği</label>
                <input type="text" id="android_rewarded_unit_id" name="android_rewarded_unit_id" maxlength="100"
                    placeholder="ca-app-pub-XXXXXXXXXXXXXXXX/XXXXXXXXXX"
                    value="{{ old('android_rewarded_unit_id', $setting?->android_rewarded_unit_id) }}">
            </div>

            <div class="field">
                <label for="ios_rewarded_unit_id">iOS ödüllü reklam birimi kimliği</label>
                <input type="text" id="ios_rewarded_unit_id" name="ios_rewarded_unit_id" maxlength="100"
                    placeholder="ca-app-pub-XXXXXXXXXXXXXXXX/XXXXXXXXXX"
                    value="{{ old('ios_rewarded_unit_id', $setting?->ios_rewarded_unit_id) }}">
            </div>

            <button type="submit" class="btn btn-save">Kaydet</button>
            <a href="{{ route('admin.apps.index') }}" class="btn btn-back">Uygulamalara dön</a>
        </form>
    </div>
@endsection
