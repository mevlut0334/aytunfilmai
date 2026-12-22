@extends('layouts.panel')

@section('title', 'Metinler')
@section('panel_name', 'Süper Admin Paneli')

@section('content')
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        th { color: #6b7280; font-weight: 600; }
        .btn { display: inline-block; padding: 6px 12px; border: 0; border-radius: 6px; color: #fff; cursor: pointer; font-size: 13px; text-decoration: none; }
        .btn-create { background: #D4A017; color: #0F172A; padding: 8px 16px; }
        .btn-edit { background: #0F172A; }
        .btn-delete { background: #b91c1c; }
        .success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .muted { color: #6b7280; font-size: 13px; }
        .warn { color: #b45309; font-size: 13px; }
        .head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
        .head h1 { margin: 0; }
        .actions { display: flex; flex-wrap: wrap; gap: 6px; }
        code { background: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-size: 13px; }
    </style>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="head">
            <h1>Uygulama Metinleri</h1>
            <a href="{{ route('admin.ui-translations.create') }}" class="btn btn-create">Yeni Metin</a>
        </div>

        <p class="muted">Mobil uygulamadaki menü, buton ve bildirim yazıları. Panel her zaman Türkçedir.</p>

        @if ($rows->isEmpty())
            <p class="muted">Henüz metin eklenmemiş.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Anahtar</th>
                        <th>Varsayılan dildeki metin</th>
                        <th>Eksik diller</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $key => $translations)
                        @php
                            $default = $languages->firstWhere('is_default', true);
                            $defaultText = $translations->firstWhere('language_id', $default?->id)?->value;
                            $missing = $languages->whereNotIn('id', $translations->pluck('language_id'));
                        @endphp
                        <tr>
                            <td><code>{{ $key }}</code></td>
                            <td>{{ \Illuminate\Support\Str::limit($defaultText ?? '-', 80) }}</td>
                            <td>
                                @if ($missing->isEmpty())
                                    <span class="muted">-</span>
                                @else
                                    <span class="warn">{{ $missing->pluck('name')->join(', ') }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.ui-translations.edit', $key) }}" class="btn btn-edit">Düzenle</a>

                                    <form method="POST" action="{{ route('admin.ui-translations.destroy', $key) }}"
                                        onsubmit="return confirm('Bu metin tüm dillerden silinecek. Emin misiniz?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete">Sil</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
