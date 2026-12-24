@extends('layouts.panel')

@section('title', 'Onaylananlar')
@section('panel_name', 'Süper Admin Paneli')

@section('content')
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #e5e7eb; font-size: 14px; vertical-align: top; }
        th { color: #6b7280; font-weight: 600; }
        .btn { padding: 8px 16px; border: 0; border-radius: 6px; background: #D4A017; color: #0F172A; cursor: pointer; font-size: 13px; }
        .success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .muted { color: #6b7280; font-size: 13px; }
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
        <h1>Onaylananlar</h1>
        <p class="muted">Geliştiricinin onayladığı, henüz yayında olmayan bölümler.</p>

        @if ($episodes->isEmpty())
            <p class="muted">Yayın bekleyen onaylı bölüm yok.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Uygulama</th>
                        <th>Dizi</th>
                        <th>Sezon</th>
                        <th>Bölüm</th>
                        <th>Başlık</th>
                        <th>Talep</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($episodes as $episode)
                        <tr>
                            <td>{{ $episode->app->name }}</td>
                            <td>{{ $episode->season->series->translated('title', $language) ?? '-' }}</td>
                            <td>{{ $episode->season->number }}</td>
                            <td>{{ $episode->number }}</td>
                            <td>
                                {{ $episode->translated('title', $language) ?? '-' }}
                                <div><a href="{{ route('admin.episodes.edit', $episode) }}">Bölümü düzenle</a></div>
                            </td>
                            <td>{{ $episode->content_request_id ? '#'.$episode->content_request_id : '-' }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.approved.publish', $episode) }}"
                                      onsubmit="return confirm('Bu bölüm yayına alınsın mı?')">
                                    @csrf
                                    <button type="submit" class="btn">Yayına al</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
