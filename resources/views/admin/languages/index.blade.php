@extends('layouts.panel')

@section('title', 'Diller')
@section('panel_name', 'Süper Admin Paneli')

@section('content')
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        th { color: #6b7280; font-weight: 600; }
        .btn { display: inline-block; padding: 6px 12px; border: 0; border-radius: 6px; color: #fff; cursor: pointer; font-size: 13px; text-decoration: none; }
        .btn-create { background: #D4A017; color: #0F172A; padding: 8px 16px; }
        .btn-edit { background: #0F172A; }
        .btn-toggle { background: #6b7280; }
        .btn-default { background: #e5e7eb; color: #0F172A; }
        .success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .muted { color: #6b7280; font-size: 13px; }
        .head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
        .head h1 { margin: 0; }
        .actions { display: flex; flex-wrap: wrap; gap: 6px; }
        code { background: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-size: 13px; }
    </style>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="head">
            <h1>Diller</h1>
            <a href="{{ route('admin.languages.create') }}" class="btn btn-create">Yeni Dil</a>
        </div>

        <p class="muted">Bu diller mobil uygulama içindir. Panel her zaman Türkçedir.</p>

        @if ($languages->isEmpty())
            <p class="muted">Henüz dil eklenmemiş.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Ad</th>
                        <th>Kod</th>
                        <th>Durum</th>
                        <th>Varsayılan</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($languages as $language)
                        <tr>
                            <td>{{ $language->name }}</td>
                            <td><code>{{ $language->code }}</code></td>
                            <td>{{ $language->is_active ? 'Aktif' : 'Pasif' }}</td>
                            <td>{{ $language->is_default ? 'Evet' : '-' }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.languages.edit', $language) }}" class="btn btn-edit">Düzenle</a>

                                    @unless ($language->is_default)
                                        <form method="POST" action="{{ route('admin.languages.toggle', $language) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-toggle">{{ $language->is_active ? 'Pasife al' : 'Aktif yap' }}</button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.languages.default', $language) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-default">Varsayılan yap</button>
                                        </form>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
