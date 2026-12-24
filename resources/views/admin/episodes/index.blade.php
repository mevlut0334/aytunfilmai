@extends('layouts.panel')

@section('title', 'Bölümler')
@section('panel_name', 'Süper Admin Paneli')

@section('content')
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        th { color: #6b7280; font-weight: 600; }
        .btn { display: inline-block; padding: 6px 12px; border: 0; border-radius: 6px; color: #fff; cursor: pointer; font-size: 13px; text-decoration: none; white-space: nowrap; }
        .btn-create { background: #D4A017; color: #0F172A; padding: 8px 16px; }
        .btn-edit { background: #0F172A; }
        .btn-delete { background: #b91c1c; }
        .btn-publish { background: #15803d; }
        .btn-unpublish { background: #6b7280; }
        .btn-premium { background: #D4A017; color: #0F172A; }
        .btn-free { background: #1d4ed8; }
        .badge-state { display: inline-block; padding: 3px 8px; border-radius: 999px; font-size: 12px; font-weight: 600; white-space: nowrap; }
        .badge-on { background: #dcfce7; color: #166534; }
        .badge-off { background: #f1f5f9; color: #475569; }
        .badge-premium { background: #fef3c7; color: #92400e; }
        .badge-free { background: #dbeafe; color: #1e40af; }
        .badge-revision { background: #fee2e2; color: #991b1b; }
        .success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .muted { color: #6b7280; font-size: 13px; }
        .head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
        .head h1 { margin: 0; }
        .actions { display: flex; flex-wrap: wrap; gap: 6px; }
        .back { display: inline-block; margin-bottom: 12px; color: #0F172A; font-size: 14px; }
        .thumb { width: 96px; height: 54px; object-fit: cover; border-radius: 4px; background: #f1f5f9; display: block; }
    </style>

    @php
        $default = $languages->firstWhere('is_default', true);
        $seriesTitle = $series->translations->firstWhere('language_id', $default?->id)?->title ?? 'Dizi #'.$series->id;
        $seasonTitle = $season->translations->firstWhere('language_id', $default?->id)?->title ?? 'Sezon '.$season->number;
    @endphp

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.seasons.index', $series) }}" class="back">&larr; Sezonlar</a>

    <div class="card">
        <div class="head">
            <h1>{{ $seriesTitle }} - {{ $seasonTitle }} - Bölümler</h1>
            <a href="{{ route('admin.episodes.create', $season) }}" class="btn btn-create">Yeni Bölüm</a>
        </div>

        <p class="muted">Uygulama: {{ $series->app->name }}</p>

        @if ($episodes->isEmpty())
            <p class="muted">Henüz bölüm eklenmemiş.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Bölüm</th>
                        <th>Kapak</th>
                        <th>Başlık</th>
                        <th>Video olan diller</th>
                        <th>Video eksik diller</th>
                        <th>Yayın</th>
                        <th>Tür</th>
                        <th>Onay</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($episodes as $episode)
                        @php
                            $translation = $episode->translations->firstWhere('language_id', $default?->id);
                            $videoIds = $episode->videos->pluck('language_id');
                            $withVideo = $languages->whereIn('id', $videoIds);
                            $withoutVideo = $languages->whereNotIn('id', $videoIds);
                        @endphp
                        <tr>
                            <td>{{ $episode->number }}</td>
                            <td>
                                @if ($translation?->cover_url)
                                    <img src="{{ $translation->cover_url }}" alt="" class="thumb">
                                @else
                                    <span class="muted">-</span>
                                @endif
                            </td>
                            <td>{{ $translation?->title ?? 'Bölüm '.$episode->number }}</td>
                            <td>{{ $withVideo->pluck('name')->join(', ') ?: '-' }}</td>
                            <td>{{ $withoutVideo->pluck('name')->join(', ') ?: '-' }}</td>
                            <td>
                                @if ($episode->is_published)
                                    <span class="badge-state badge-on">Yayında</span>
                                @else
                                    <span class="badge-state badge-off">Yayında değil</span>
                                @endif

                                @if ($episode->published_at)
                                    <div class="muted">İlk yayın: {{ $episode->published_at->format('d.m.Y H:i') }}</div>
                                @endif
                            </td>
                            <td>
                                @if ($episode->is_premium)
                                    <span class="badge-state badge-premium">Premium</span>
                                @else
                                    <span class="badge-state badge-free">Serbest</span>
                                @endif
                            </td>
                            <td>
                                @if ($episode->approval_status === \App\Models\Episode::APPROVAL_PENDING)
                                    <span class="badge-state badge-premium">Onay bekliyor</span>
                                @elseif ($episode->approval_status === \App\Models\Episode::APPROVAL_REVISION)
                                    <span class="badge-state badge-revision">Revizyon istendi</span>
                                @elseif ($episode->approval_status === \App\Models\Episode::APPROVAL_APPROVED)
                                    <span class="badge-state badge-on">Onaylandı</span>
                                @else
                                    <span class="muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <form method="POST" action="{{ route('admin.episodes.publish', $episode) }}">
                                        @csrf
                                        <button type="submit" class="btn {{ $episode->is_published ? 'btn-unpublish' : 'btn-publish' }}">
                                            {{ $episode->is_published ? 'Pasife al' : 'Yayına al' }}
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.episodes.premium', $episode) }}">
                                        @csrf
                                        <button type="submit" class="btn {{ $episode->is_premium ? 'btn-free' : 'btn-premium' }}">
                                            {{ $episode->is_premium ? 'Serbest yap' : 'Premium yap' }}
                                        </button>
                                    </form>

                                    <a href="{{ route('admin.episodes.edit', $episode) }}" class="btn btn-edit">Düzenle</a>

                                    <form method="POST" action="{{ route('admin.episodes.destroy', $episode) }}"
                                        onsubmit="return confirm('Bu bölüm tüm çevirileri ve videolarıyla kalıcı olarak silinecek. Emin misiniz?')">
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
