@extends('layouts.panel')

@section('title', 'İzleyiciler')
@section('panel_name', 'Süper Admin Paneli')

@section('content')
    <style>
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        th { color: #6b7280; font-weight: 600; }
        .btn { display: inline-block; padding: 6px 12px; border-radius: 6px; background: #475569; color: #fff; font-size: 13px; text-decoration: none; }
        .muted { color: #6b7280; font-size: 13px; }
        .head { margin-bottom: 16px; }
        .head h1 { margin: 0; }
        .stats { display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 16px; font-size: 14px; }
        .pages { display: flex; align-items: center; gap: 12px; margin-top: 16px; }
    </style>

    <div class="card">
        <div class="head">
            <h1>İzleyiciler</h1>
            <span class="muted">{{ $app->name }} · <a href="{{ route('admin.apps.index') }}">Uygulamalara dön</a></span>
        </div>

        <div class="stats">
            <span>Toplam: <strong>{{ $total }}</strong></span>
            <span>Hesaplı: <strong>{{ $accounts }}</strong></span>
            <span>Misafir: <strong>{{ $guests }}</strong></span>
        </div>

        @if ($viewers->isEmpty())
            <p class="muted">Henüz izleyici yok.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>E-posta</th>
                            <th>Dil</th>
                            <th>Kayıt tarihi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($viewers as $viewer)
                            <tr>
                                <td>{{ $viewer->id }}</td>
                                <td>
                                    @if ($viewer->isGuest())
                                        <span class="muted">Misafir</span>
                                    @else
                                        {{ $viewer->email }}
                                    @endif
                                </td>
                                <td>{{ $viewer->language?->name ?? '-' }}</td>
                                <td>{{ $viewer->created_at?->format('d.m.Y H:i') ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if ($viewers->hasPages())
            <div class="pages">
                @unless ($viewers->onFirstPage())
                    <a href="{{ $viewers->previousPageUrl() }}" class="btn">← Önceki</a>
                @endunless

                <span class="muted">Sayfa {{ $viewers->currentPage() }} / {{ $viewers->lastPage() }}</span>

                @if ($viewers->hasMorePages())
                    <a href="{{ $viewers->nextPageUrl() }}" class="btn">Sonraki →</a>
                @endif
            </div>
        @endif
    </div>
@endsection
