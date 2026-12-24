@extends('layouts.panel')

@section('title', 'Talepler')
@section('panel_name', 'Süper Admin Paneli')

@section('content')
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #e5e7eb; font-size: 14px; vertical-align: top; }
        th { color: #6b7280; font-weight: 600; }
        .btn-danger { padding: 8px 16px; border: 0; border-radius: 6px; background: #dc2626; color: #fff; cursor: pointer; font-size: 13px; }
        .success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .muted { color: #6b7280; font-size: 13px; }
        .note { min-width: 200px; max-width: 360px; white-space: pre-line; overflow-wrap: anywhere; }
        .images { display: flex; flex-wrap: wrap; gap: 8px; max-width: 280px; }
        .thumb { width: 80px; font-size: 12px; color: #0F172A; text-decoration: none; overflow-wrap: anywhere; }
        .thumb img { display: block; width: 80px; height: 80px; object-fit: cover; border-radius: 6px; border: 1px solid #e5e7eb; }
        .thumb span { display: block; color: #6b7280; }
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
        <h1>Talepler</h1>

        @if ($requests->isEmpty())
            <p class="muted">İşlenecek talep yok.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tarih</th>
                        <th>Geliştirici / Uygulama</th>
                        <th>Dizi</th>
                        <th>Konu / Senaryo</th>
                        <th>Görseller</th>
                        <th>Bölüm (teslim / istenen)</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($requests as $contentRequest)
                        <tr>
                            <td>#{{ $contentRequest->id }}</td>
                            <td>{{ $contentRequest->created_at?->format('d.m.Y H:i') ?? '-' }}</td>
                            <td>
                                {{ $contentRequest->developer->name }}
                                <div class="muted">{{ $contentRequest->app->name }}</div>
                            </td>
                            <td>
                                @if ($contentRequest->is_continuation)
                                    Devam: {{ $contentRequest->series?->translated('title', $language) ?? 'silinmiş dizi' }}
                                @else
                                    Yeni dizi
                                @endif
                            </td>
                            <td><div class="note">{{ $contentRequest->note }}</div></td>
                            <td>
                                @if ($contentRequest->images->isEmpty())
                                    -
                                @else
                                    <div class="images">
                                        @foreach ($contentRequest->images as $image)
                                            <a class="thumb" href="{{ route('admin.requests.images.show', $image) }}" target="_blank" rel="noopener">
                                                <img src="{{ route('admin.requests.images.show', $image) }}" alt="{{ $image->name }}">
                                                {{ $image->name }}
                                                <span>{{ $image->type === \App\Models\ContentRequestImage::TYPE_CHARACTER ? 'Karakter' : 'Ortam' }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td>{{ $contentRequest->episodes_count }} / {{ $contentRequest->episode_count }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.requests.cancel', $contentRequest) }}"
                                    onsubmit="return confirm('Talep iptal edilsin ve {{ max(0, $contentRequest->episode_count - $contentRequest->episodes_count) }} bölüm hakkı iade edilsin mi?')">
                                    @csrf
                                    <button type="submit" class="btn-danger">İptal et</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
