@extends('layouts.panel')

@section('title', 'Kategoriler')
@section('panel_name', 'Süper Admin Paneli')

@section('content')
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        th { color: #6b7280; font-weight: 600; }
        .btn { display: inline-block; padding: 6px 12px; border: 0; border-radius: 6px; color: #fff; cursor: pointer; font-size: 13px; text-decoration: none; }
        .btn-create { background: #D4A017; color: #0F172A; padding: 8px 16px; }
        .btn-edit { background: #0F172A; }
        .btn-delete { background: #b91c1c; }
        .success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .muted { color: #6b7280; font-size: 13px; }
        .warn { color: #b45309; font-size: 13px; }
        .head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
        .head h1 { margin: 0; }
        .actions { display: flex; flex-wrap: wrap; gap: 6px; }
        .filter { margin-bottom: 16px; }
        .filter select { padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; max-width: 100%; }
    </style>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="head">
            <h1>Kategoriler</h1>
            <a href="{{ route('admin.categories.create', array_filter(['app' => $appId])) }}" class="btn btn-create">Yeni Kategori</a>
        </div>

        <form method="GET" action="{{ route('admin.categories.index') }}" class="filter">
            <select name="app" onchange="this.form.submit()">
                <option value="">Tüm uygulamalar</option>
                @foreach ($apps as $app)
                    <option value="{{ $app->id }}" @selected($appId === $app->id)>{{ $app->name }}</option>
                @endforeach
            </select>
        </form>

        @if ($categories->isEmpty())
            <p class="muted">Henüz kategori eklenmemiş.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ad</th>
                        <th>Uygulama</th>
                        <th>Dizi sayısı</th>
                        <th>Adı eksik diller</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        @php
                            $default = $languages->firstWhere('is_default', true);
                            $translation = $category->translations->firstWhere('language_id', $default?->id);
                            $missing = $languages->whereNotIn('id', $category->translations->pluck('language_id'));
                        @endphp
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>{{ $translation?->name ?? '-' }}</td>
                            <td>{{ $category->app->name }}</td>
                            <td>{{ $category->series_count }}</td>
                            <td>
                                @if ($missing->isEmpty())
                                    <span class="muted">-</span>
                                @else
                                    <span class="warn">{{ $missing->pluck('name')->join(', ') }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-edit">Düzenle</a>

                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                        onsubmit="return confirm('Bu kategori kalıcı olarak silinecek. Diziler silinmez. Emin misiniz?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete">Sil</button>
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
