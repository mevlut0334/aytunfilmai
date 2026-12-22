@extends('layouts.panel')

@section('title', 'Sezonlar')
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
        .head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
        .head h1 { margin: 0; }
        .actions { display: flex; flex-wrap: wrap; gap: 6px; }
        .back { display: inline-block; margin-bottom: 12px; color: #0F172A; font-size: 14px; }
        .thumb { width: 48px; height: 68px; object-fit: cover; border-radius: 4px; background: #f1f5f9; display: block; }
    </style>

    @php
        $default = $languages->firstWhere('is_default', true);
        $seriesTitle = $series->translations->firstWhere('language_id', $default?->id)?->title ?? 'Dizi #'.$series->id;
    @endphp

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.series.index') }}" class="back">&larr; Diziler</a>

    <div class="card">
        <div class="head">
            <h1>{{ $seriesTitle }} - Sezonlar</h1>
            <a href="{{ route('admin.seasons.create', $series) }}" class="btn btn-create">Yeni Sezon</a>
        </div>

        <p class="muted">Uygulama: {{ $series->app->name }}</p>

        @if ($seasons->isEmpty())
            <p class="muted">Henüz sezon eklenmemiş.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Sezon</th>
                        <th>Afiş</th>
                        <th>Başlık</th>
                        <th>Girilen diller</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($seasons as $season)
                        @php
                            $translation = $season->translations->firstWhere('language_id', $default?->id);
                            $filledLanguages = $languages->whereIn('id', $season->translations->pluck('language_id'));
                        @endphp
                        <tr>
                            <td>{{ $season->number }}</td>
                            <td>
                                @if ($translation?->poster_url)
                                    <img src="{{ $translation->poster_url }}" alt="" class="thumb">
                                @else
                                    <span class="muted">-</span>
                                @endif
                            </td>
                            <td>{{ $translation?->title ?? 'Sezon '.$season->number }}</td>
                            <td>{{ $filledLanguages->pluck('name')->join(', ') ?: '-' }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.episodes.index', $season) }}" class="btn btn-edit">Bölümler</a>
                                    <a href="{{ route('admin.seasons.edit', $season) }}" class="btn btn-edit">Düzenle</a>

                                    <form method="POST" action="{{ route('admin.seasons.destroy', $season) }}"
                                        onsubmit="return confirm('Bu sezon tüm çevirileriyle kalıcı olarak silinecek. Emin misiniz?')">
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
