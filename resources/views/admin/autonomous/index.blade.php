@extends('layouts.panel')

@section('title', 'Otonom')
@section('panel_name', 'Süper Admin Paneli')

@section('content')
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #e5e7eb; font-size: 14px; vertical-align: top; }
        th { color: #6b7280; font-weight: 600; }
        .btn { padding: 8px 14px; border: 0; border-radius: 6px; background: #D4A017; color: #0F172A; cursor: pointer; font-size: 13px; }
        .btn-outline { background: transparent; border: 1px solid #D4A017; }
        .success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .muted { color: #6b7280; font-size: 13px; }
        .note { min-width: 200px; max-width: 320px; white-space: pre-line; overflow-wrap: anywhere; }
        .filters { display: flex; flex-wrap: wrap; gap: 8px 24px; margin-bottom: 12px; font-size: 14px; }
        .filters a { color: #6b7280; margin-right: 10px; }
        .filters a.active { color: #0F172A; font-weight: 600; }
        .expired td { background: #fef3c7; }
        .expired-label { color: #991b1b; font-weight: 600; }
        .remaining { font-size: 20px; font-weight: 600; margin-bottom: 6px; }
        .actions { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
        .actions input { width: 80px; padding: 7px; border: 1px solid #d1d5db; border-radius: 6px; font: inherit; }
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

    @php
        // Filtre ve sıralama adres çubuğunda taşınır.
        $sortQuery = $sortByRemaining ? ['sort' => 'remaining'] : [];
        $filterQuery = $onlyRemaining ? ['remaining' => 1] : [];
    @endphp

    <div class="card">
        <h1>Otonom</h1>

        <div class="filters">
            <div>
                <a href="{{ route('admin.autonomous.index', $sortQuery) }}"
                   class="{{ $onlyRemaining ? '' : 'active' }}">Tümü</a>
                <a href="{{ route('admin.autonomous.index', $sortQuery + ['remaining' => 1]) }}"
                   class="{{ $onlyRemaining ? 'active' : '' }}">Kotası bitmemiş olanlar</a>
            </div>
            <div>
                <a href="{{ route('admin.autonomous.index', $filterQuery) }}"
                   class="{{ $sortByRemaining ? '' : 'active' }}">Döngü tarihine göre</a>
                <a href="{{ route('admin.autonomous.index', $filterQuery + ['sort' => 'remaining']) }}"
                   class="{{ $sortByRemaining ? 'active' : '' }}">Kalana göre</a>
            </div>
        </div>

        @if ($apps->isEmpty())
            <p class="muted">Listelenecek otonom uygulama yok.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Geliştirici / Uygulama</th>
                        <th>Not</th>
                        <th>Haftalık hedef</th>
                        <th>Döngü</th>
                        <th>Kalan gün</th>
                        <th>Kalan bölüm</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($apps as $app)
                        @php
                            $expired = $app->isAutonomousCycleExpired();
                            $day = $app->autonomousCycleDay();
                            // Bugün dahil kalan gün.
                            $daysLeft = max(0, \App\Models\App::CYCLE_DAYS - $day + 1);
                        @endphp

                        <tr class="{{ $expired ? 'expired' : '' }}">
                            <td>
                                {{ $app->developer->name }}
                                <div class="muted">{{ $app->name }}</div>
                            </td>
                            <td><div class="note">{{ $app->autonomous_note ?: '-' }}</div></td>
                            <td>{{ $app->autonomous_weekly_count }}</td>
                            <td>
                                @if ($expired)
                                    <span class="expired-label">süre doldu</span>
                                @else
                                    {{ $day }}. gün / {{ \App\Models\App::CYCLE_DAYS }}
                                @endif
                                <div class="muted">Başlangıç: {{ $app->autonomous_cycle_started_at?->format('d.m.Y') }}</div>
                            </td>
                            <td>{{ $daysLeft }}</td>
                            <td>
                                <div class="remaining">{{ $app->autonomous_remaining }}</div>

                                <div class="actions">
                                    <form method="POST" action="{{ route('admin.autonomous.remaining', $app) }}">
                                        @csrf
                                        <input type="hidden" name="action" value="decrease">
                                        <button type="submit" class="btn btn-outline" @disabled($app->autonomous_remaining <= 0)>−1</button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.autonomous.remaining', $app) }}">
                                        @csrf
                                        <input type="hidden" name="action" value="increase">
                                        <button type="submit" class="btn btn-outline" @disabled($app->autonomous_remaining >= $maxRemaining)>+1</button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.autonomous.remaining', $app) }}" class="actions">
                                        @csrf
                                        <input type="hidden" name="action" value="set">
                                        <input type="number" name="remaining" min="0" max="{{ $maxRemaining }}" required
                                               value="{{ $app->autonomous_remaining }}" aria-label="Kalan bölüm">
                                        <button type="submit" class="btn">Kaydet</button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.autonomous.cycle', $app) }}"
                                          onsubmit="return confirm('Yeni döngü başlatılsın mı? Kalan sayaç haftalık sayıya kurulacak.')">
                                        @csrf
                                        <button type="submit" class="btn">Yeni döngü</button>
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
