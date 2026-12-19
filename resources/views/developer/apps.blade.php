@extends('layouts.panel')

@section('title', 'Uygulamalarım')
@section('panel_name', 'Geliştirici Paneli')

@section('content')
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        th { color: #6b7280; font-weight: 600; }
        .muted { color: #6b7280; font-size: 13px; }
        code { background: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-size: 13px; }
    </style>

    <div class="card">
        <h1>Uygulamalarım</h1>

        @if ($apps->isEmpty())
            <p class="muted">Henüz size atanmış uygulama yok. Uygulamalar süper admin tarafından eklenir.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Ad</th>
                        <th>Slug</th>
                        <th>Oluşturulma</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($apps as $app)
                        <tr>
                            <td>{{ $app->name }}</td>
                            <td><code>{{ $app->slug }}</code></td>
                            <td>{{ $app->created_at?->format('d.m.Y H:i') ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <p class="muted" style="margin-top: 16px;">
                Mobil uygulamanızda her istekte <code>X-App-Slug</code> başlığına yukarıdaki slug değerini yazın.
            </p>
        @endif
    </div>
@endsection
