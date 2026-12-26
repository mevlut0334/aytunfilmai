@extends('layouts.panel')

@section('title', 'Ana Sayfa Düzeni')
@section('panel_name', 'Süper Admin Paneli')

@section('content')
    <style>
        .btn { display: inline-block; padding: 6px 12px; border: 0; border-radius: 6px; color: #fff; cursor: pointer; font-size: 13px; text-decoration: none; }
        .btn-create { background: #D4A017; color: #0F172A; padding: 8px 16px; }
        .btn-edit { background: #0F172A; }
        .btn-move { background: #475569; }
        .btn-delete { background: #b91c1c; }
        .btn:disabled { opacity: .35; cursor: default; }
        .success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .muted { color: #6b7280; font-size: 13px; }
        .head { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 16px; }
        .head h1, .head h2 { margin: 0; }
        .head h2 { font-size: 17px; }
        .actions { display: flex; flex-wrap: wrap; gap: 6px; }
        .section { border: 1px solid #e5e7eb; border-radius: 8px; padding: 16px; margin-bottom: 16px; }
        .items { display: flex; gap: 12px; overflow-x: auto; padding-bottom: 8px; margin-bottom: 12px; }
        .item { flex: 0 0 130px; font-size: 13px; }
        .item .thumb { width: 130px; height: 184px; object-fit: cover; border-radius: 6px; background: #f1f5f9; display: block; }
        .item .title { margin: 6px 0; overflow-wrap: anywhere; }
        .add { display: flex; flex-wrap: wrap; gap: 8px; }
        .add input { padding: 7px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; width: 140px; }
    </style>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    @php
        $default = $languages->firstWhere('is_default', true);
    @endphp

    <div class="card">
        <div class="head">
            <div>
                <h1>Ana Sayfa Düzeni</h1>
                <span class="muted">{{ $app->name }} · <a href="{{ route('admin.apps.index') }}">Uygulamalara dön</a></span>
            </div>
            <a href="{{ route('admin.home-sections.create', $app) }}" class="btn btn-create">Yeni Satır</a>
        </div>

        @forelse ($sections as $section)
            <div class="section">
                <div class="head">
                    <h2>{{ $section->translations->firstWhere('language_id', $default?->id)?->title ?? '-' }}</h2>

                    <div class="actions">
                        <form method="POST" action="{{ route('admin.home-sections.move', [$app, $section]) }}">
                            @csrf
                            <input type="hidden" name="direction" value="up">
                            <button type="submit" class="btn btn-move" @disabled($loop->first)>↑ Yukarı</button>
                        </form>

                        <form method="POST" action="{{ route('admin.home-sections.move', [$app, $section]) }}">
                            @csrf
                            <input type="hidden" name="direction" value="down">
                            <button type="submit" class="btn btn-move" @disabled($loop->last)>↓ Aşağı</button>
                        </form>

                        <a href="{{ route('admin.home-sections.edit', [$app, $section]) }}" class="btn btn-edit">Düzenle</a>

                        <form method="POST" action="{{ route('admin.home-sections.destroy', [$app, $section]) }}"
                            onsubmit="return confirm('Bu satır silinecek, diziler silinmez. Emin misiniz?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">Sil</button>
                        </form>
                    </div>
                </div>

                @if ($section->items->isEmpty())
                    <p class="muted">Bu satırda henüz dizi yok.</p>
                @else
                    <div class="items">
                        @foreach ($section->items as $item)
                            @php
                                $translation = $item->series->translations->firstWhere('language_id', $default?->id);
                            @endphp

                            <div class="item">
                                @if ($translation?->poster_url)
                                    <img src="{{ $translation->poster_url }}" alt="" class="thumb">
                                @else
                                    <div class="thumb"></div>
                                @endif

                                <div class="title">{{ $translation?->title ?? '-' }} <span class="muted">(ID {{ $item->series_id }})</span></div>

                                <div class="actions">
                                    <form method="POST" action="{{ route('admin.home-sections.items.move', [$app, $section, $item]) }}">
                                        @csrf
                                        <input type="hidden" name="direction" value="left">
                                        <button type="submit" class="btn btn-move" title="Sola taşı" @disabled($loop->first)>←</button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.home-sections.items.move', [$app, $section, $item]) }}">
                                        @csrf
                                        <input type="hidden" name="direction" value="right">
                                        <button type="submit" class="btn btn-move" title="Sağa taşı" @disabled($loop->last)>→</button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.home-sections.items.destroy', [$app, $section, $item]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete">Çıkar</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.home-sections.items.store', [$app, $section]) }}" class="add">
                    @csrf
                    <input type="number" name="series_id" min="1" placeholder="Dizi ID" required>
                    <button type="submit" class="btn btn-edit">Dizi Ekle</button>
                </form>
            </div>
        @empty
            <p class="muted">Henüz satır eklenmemiş.</p>
        @endforelse
    </div>
@endsection
