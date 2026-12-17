@extends('layouts.panel')

@section('title', 'Başvurular')
@section('panel_name', 'Süper Admin Paneli')

@section('content')
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        th { color: #6b7280; font-weight: 600; }
        .actions { display: flex; gap: 8px; }
        .btn { padding: 6px 12px; border: 0; border-radius: 6px; color: #fff; cursor: pointer; font-size: 13px; }
        .btn-approve { background: #16a34a; }
        .btn-reject { background: #dc2626; }
        .success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .empty { color: #6b7280; font-size: 14px; }
    </style>

    <div class="card">
        <h1>Bekleyen Başvurular</h1>

        @if (session('status'))
            <div class="success">{{ session('status') }}</div>
        @endif

        @if ($applications->isEmpty())
            <p class="empty">Bekleyen başvuru yok.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Ad Soyad</th>
                        <th>E-posta</th>
                        <th>Telefon</th>
                        <th>Başvuru Tarihi</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($applications as $application)
                        <tr>
                            <td>{{ $application->name }}</td>
                            <td>{{ $application->email }}</td>
                            <td>{{ $application->phone ?? '-' }}</td>
                            <td>{{ $application->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <div class="actions">
                                    <form method="POST" action="{{ route('admin.applications.approve', $application) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-approve">Onayla</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.applications.reject', $application) }}">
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
@endsection
