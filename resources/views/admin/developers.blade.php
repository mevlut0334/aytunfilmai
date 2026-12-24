@extends('layouts.panel')

@section('title', 'Geliştiriciler')
@section('panel_name', 'Süper Admin Paneli')

@section('content')
    <style>
        .card + .card { margin-top: 24px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        th { color: #6b7280; font-weight: 600; }
        .btn { padding: 6px 12px; border: 0; border-radius: 6px; color: #fff; cursor: pointer; font-size: 13px; }
        .btn-approve { background: #16a34a; }
        .btn-reject { background: #dc2626; }
        .btn-credit { background: #D4A017; color: #0F172A; text-decoration: none; display: inline-block; }
        .actions { display: flex; gap: 8px; align-items: center; }
        .success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .empty { color: #6b7280; font-size: 14px; }
    </style>

    @if (session('status'))
        <div class="success">{{ session('status') }}</div>
    @endif

    <div class="card">
        <h1>Onaylı Geliştiriciler</h1>

        @if ($approved->isEmpty())
            <p class="empty">Onaylı geliştirici yok.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Ad Soyad</th>
                        <th>E-posta</th>
                        <th>Telefon</th>
                        <th>Kayıt Tarihi</th>
                        <th>Bölüm Hakkı</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($approved as $developer)
                        <tr>
                            <td>{{ $developer->name }}</td>
                            <td>{{ $developer->email }}</td>
                            <td>{{ $developer->phone ?? '-' }}</td>
                            <td>{{ $developer->created_at?->format('d.m.Y H:i') ?? '-' }}</td>
                            <td>{{ $developer->creditBalance() }}</td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-credit" href="{{ route('admin.credits.show', $developer) }}">Bakiye</a>
                                    <form method="POST" action="{{ route('admin.applications.reject', $developer) }}" onsubmit="return confirm('Bu geliştirici reddedilecek ve panele erişimi kapanacak. Emin misiniz?')">
                                        @csrf
                                        <button type="submit" class="btn btn-reject">Reddet</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="card">
        <h1>Reddedilen Geliştiriciler</h1>

        @if ($rejected->isEmpty())
            <p class="empty">Reddedilen geliştirici yok.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Ad Soyad</th>
                        <th>E-posta</th>
                        <th>Telefon</th>
                        <th>Kayıt Tarihi</th>
                        <th>Bölüm Hakkı</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rejected as $developer)
                        <tr>
                            <td>{{ $developer->name }}</td>
                            <td>{{ $developer->email }}</td>
                            <td>{{ $developer->phone ?? '-' }}</td>
                            <td>{{ $developer->created_at?->format('d.m.Y H:i') ?? '-' }}</td>
                            <td>{{ $developer->creditBalance() }}</td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-credit" href="{{ route('admin.credits.show', $developer) }}">Bakiye</a>
                                    <form method="POST" action="{{ route('admin.applications.approve', $developer) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-approve">Onayla</button>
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
