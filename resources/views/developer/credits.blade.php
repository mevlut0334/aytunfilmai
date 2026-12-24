@extends('layouts.panel')

@section('title', 'Bakiye')
@section('panel_name', 'Geliştirici Paneli')

@section('content')
    <style>
        .card + .card { margin-top: 24px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        th { color: #6b7280; font-weight: 600; }
        .btn { display: inline-block; padding: 10px 18px; border-radius: 6px; background: #D4A017; color: #0F172A; text-decoration: none; font-size: 14px; font-weight: 600; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .muted { color: #6b7280; font-size: 14px; }
        .balance { font-size: 16px; margin: 0 0 16px; }
        .balance strong { font-size: 24px; }
        .plus { color: #16a34a; font-weight: 600; }
        .minus { color: #dc2626; font-weight: 600; }
    </style>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <h1>Bölüm Bakiyesi</h1>
        <p class="balance">Üretebileceğin bölüm: <strong>{{ $balance }}</strong></p>

        @if ($purchaseUrl)
            <a class="btn" href="{{ $purchaseUrl }}" target="_blank" rel="noopener noreferrer">Bölüm satın al</a>
            <p class="muted">Ödemen kontrol edildikten sonra bölüm hakkın bakiyene eklenir.</p>
        @else
            <p class="muted">Satın alma şu an kullanılamıyor.</p>
        @endif
    </div>

    <div class="card">
        <h1>Hareket Geçmişi</h1>

        @if ($transactions->isEmpty())
            <p class="muted">Henüz hareket yok.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Tarih</th>
                        <th>Miktar</th>
                        <th>Tür</th>
                        <th>Not</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->created_at?->format('d.m.Y H:i') ?? '-' }}</td>
                            <td class="{{ $transaction->amount > 0 ? 'plus' : 'minus' }}">{{ $transaction->amount > 0 ? '+' : '' }}{{ $transaction->amount }}</td>
                            <td>{{ ['purchase' => 'Satın alma', 'manual' => 'Manuel düzeltme', 'request' => 'Talep'][$transaction->type] ?? $transaction->type }}</td>
                            <td>{{ $transaction->note ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
