@extends('layouts.panel')

@section('title', 'Süper Adminler')
@section('panel_name', 'Süper Admin Paneli')

@section('content')
    <style>
        .card + .card { margin-top: 24px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        th { color: #6b7280; font-weight: 600; }
        .btn { padding: 6px 12px; border: 0; border-radius: 6px; color: #fff; cursor: pointer; font-size: 13px; }
        .btn-create { background: #D4A017; color: #0F172A; padding: 8px 16px; }
        .btn-delete { background: #dc2626; }
        .success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .muted { color: #6b7280; font-size: 13px; }
        .field { margin-bottom: 12px; max-width: 400px; }
        .field label { display: block; font-size: 14px; margin-bottom: 4px; }
        .field input { width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; }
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
        <h1>Süper Adminler</h1>

        <table>
            <thead>
                <tr>
                    <th>Ad Soyad</th>
                    <th>E-posta</th>
                    <th>Oluşturulma</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($admins as $admin)
                    <tr>
                        <td>{{ $admin->name }}</td>
                        <td>{{ $admin->email }}</td>
                        <td>{{ $admin->created_at?->format('d.m.Y H:i') ?? '-' }}</td>
                        <td>
                            @if ($admin->is(auth()->user()))
                                <span class="muted">Bu sizsiniz</span>
                            @else
                                <form method="POST" action="{{ route('admin.super-admins.destroy', $admin) }}" onsubmit="return confirm('Bu süper admin kalıcı olarak silinecek. Emin misiniz?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete">Sil</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card">
        <h1>Yeni Süper Admin</h1>

        <form method="POST" action="{{ route('admin.super-admins.store') }}">
            @csrf

            <div class="field">
                <label for="name">Ad Soyad</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="field">
                <label for="email">E-posta</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="field">
                <label for="password">Şifre (en az 8 karakter)</label>
                <input id="password" type="password" name="password" minlength="8" autocomplete="new-password" required>
            </div>

            <div class="field">
                <label for="password_confirmation">Şifre (tekrar)</label>
                <input id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required>
            </div>

            <button type="submit" class="btn btn-create">Oluştur</button>
        </form>
    </div>
@endsection
