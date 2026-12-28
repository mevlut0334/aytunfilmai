@extends('layouts.panel')

@section('title', 'Uygulamalar')
@section('panel_name', 'Süper Admin Paneli')

@section('content')
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        th { color: #6b7280; font-weight: 600; }
        .btn { display: inline-block; padding: 6px 12px; border: 0; border-radius: 6px; color: #fff; cursor: pointer; font-size: 13px; text-decoration: none; }
        .btn-create { background: #D4A017; color: #0F172A; padding: 8px 16px; }
        .btn-home { background: #D4A017; color: #0F172A; }
        .btn-slider { background: #475569; }
        .btn-viewers { background: #475569; }
        .btn-ads { background: #475569; }
        .btn-store { background: #475569; }
        .btn-edit { background: #0F172A; }
        .success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .muted { color: #6b7280; font-size: 13px; }
        .head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
        .head h1 { margin: 0; }
        .actions { display: flex; flex-wrap: wrap; gap: 6px; }
        code { background: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-size: 13px; }
    </style>

    @if (session('status'))
        <div class="success">{{ session('status') }}</div>
    @endif

    <div class="card">
        <div class="head">
            <h1>Uygulamalar</h1>
            <a href="{{ route('admin.apps.create') }}" class="btn btn-create">Yeni Uygulama</a>
        </div>

        @if ($apps->isEmpty())
            <p class="muted">Henüz uygulama eklenmemiş.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Ad</th>
                        <th>Slug</th>
                        <th>Geliştirici</th>
                        <th>Oluşturulma</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($apps as $app)
                        <tr>
                            <td>{{ $app->name }}</td>
                            <td><code>{{ $app->slug }}</code></td>
                            <td>
                                {{ $app->developer->name }}
                                @unless ($app->developer->isApproved())
                                    <span class="muted">(onaylı değil, yayın kapalı)</span>
                                @endunless
                            </td>
                            <td>{{ $app->created_at?->format('d.m.Y H:i') ?? '-' }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.home-sections.index', $app) }}" class="btn btn-home">Ana Sayfa</a>
                                    <a href="{{ route('admin.slides.index', $app) }}" class="btn btn-slider">Slider</a>
                                    <a href="{{ route('admin.viewers.index', $app) }}" class="btn btn-viewers">İzleyiciler</a>
                                    <a href="{{ route('admin.ad-settings.edit', $app) }}" class="btn btn-ads">Reklam</a>
                                    <a href="{{ route('admin.store-settings.edit', $app) }}" class="btn btn-store">Mağaza</a>
                                    <a href="{{ route('admin.apps.edit', $app) }}" class="btn btn-edit">Düzenle</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
