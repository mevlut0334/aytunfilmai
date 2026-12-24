@extends('layouts.panel')

@section('title', 'Bölüm Bakiyesi')
@section('panel_name', 'Süper Admin Paneli')

@section('content')
    <style>
        .card + .card { margin-top: 24px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        th { color: #6b7280; font-weight: 600; }
        .btn { padding: 8px 16px; border: 0; border-radius: 6px; background: #D4A017; color: #0F172A; cursor: pointer; font-size: 13px; }
        .success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .muted { color: #6b7280; font-size: 14px; }
        .back { display: inline-block; margin-bottom: 16px; color: #0F172A; font-size: 14px; }
        .balance { font-size: 16px; margin: 0; }
        .balance strong { font-size: 24px; }
        .field { margin-bottom: 12px; max-width: 400px; }
        .field label { display: block; font-size: 14px; margin-bottom: 4px; }
        .field input, .field select { width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; background: #fff; }
        .plus { color: #16a34a; font-weight: 600; }
        .minus { color: #dc2626; font-weight: 600; }
    </style>

    <a class="back" href="{{ route('admin.developers') }}">&larr; Geliştiriciler</a>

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
        <h1>{{ $developer->name }}</h1>
        <p class="muted">{{ $developer->email }}</p>
        <p class="balance">Kalan bölüm hakkı: <strong>{{ $balance }}</strong></p>
    </div>

    <div class="card">
        <h1>Bakiye Ekle / Düş</h1>

        <form method="POST" action="{{ route('admin.credits.store', $developer) }}">
            @csrf

            <div class="field">
                <label for="direction">İşlem</label>
                <select id="direction" name="direction" required>
                    <option value="add" @selected(old('direction') === 'add')>Ekle</option>
                    <option value="subtract" @selected(old('direction') === 'subtract')>Düş</option>
                </select>
            </div>

            <div class="field">
                <label for="amount">Miktar (bölüm)</label>
                <input id="amount" type="number" name="amount" min="1" max="1000" step="1" value="{{ old('amount') }}" required>
            </div>

            <div class="field">
                <label for="type">Tür (düşme yalnızca manuel düzeltme olabilir)</label>
                <select id="type" name="type" required>
                    <option value="purchase" @selected(old('type') === 'purchase')>Satın alma</option>
                    <option value="manual" @selected(old('type') === 'manual')>Manuel düzeltme</option>
                </select>
            </div>

            <div class="field">
                <label for="note">Not (isteğe bağlı)</label>
                <input id="note" type="text" name="note" maxlength="500" value="{{ old('note') }}">
            </div>

            <button type="submit" class="btn">Kaydet</button>
        </form>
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
                        <th>İşlemi Yapan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->created_at?->format('d.m.Y H:i') ?? '-' }}</td>
                            <td class="{{ $transaction->amount > 0 ? 'plus' : 'minus' }}">{{ $transaction->amount > 0 ? '+' : '' }}{{ $transaction->amount }}</td>
                            <td>{{ ['purchase' => 'Satın alma', 'manual' => 'Manuel düzeltme', 'request' => 'Talep harcaması'][$transaction->type] ?? $transaction->type }}</td>
                            <td>{{ $transaction->note ?? '-' }}</td>
                            <td>{{ $transaction->creator?->name ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
