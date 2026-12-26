@extends('layouts.panel')

@section('title', 'Slider')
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
        .head h1 { margin: 0; }
        .slide { display: flex; flex-wrap: wrap; gap: 16px; border: 1px solid #e5e7eb; border-radius: 8px; padding: 16px; margin-bottom: 16px; }
        .slide .thumb { width: 240px; max-width: 100%; height: 135px; object-fit: cover; border-radius: 6px; background: #f1f5f9; display: block; }
        .slide .info { flex: 1; min-width: 200px; font-size: 14px; }
        .slide .link { margin-bottom: 8px; overflow-wrap: anywhere; }
        .actions { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 12px; }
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
                <h1>Slider</h1>
                <span class="muted">{{ $app->name }} · <a href="{{ route('admin.apps.index') }}">Uygulamalara dön</a></span>
            </div>
            <a href="{{ route('admin.slides.create', $app) }}" class="btn btn-create">Yeni Slayt</a>
        </div>

        @forelse ($slides as $slide)
            @php
                $translation = $slide->translations->firstWhere('language_id', $default?->id);
                $missing = $languages->whereNotIn('id', $slide->translations->pluck('language_id')->all());
            @endphp

            <div class="slide">
                @if ($translation?->image_url)
                    <img src="{{ $translation->image_url }}" alt="" class="thumb">
                @else
                    <div class="thumb"></div>
                @endif

                <div class="info">
                    <div class="link">
                        <a href="{{ $slide->link_url }}" target="_blank" rel="noopener noreferrer">{{ $slide->link_url }}</a>
                    </div>

                    @if ($missing->isNotEmpty())
                        <div class="muted">Görseli olmayan diller: {{ $missing->pluck('name')->implode(', ') }}</div>
                    @endif

                    <div class="actions">
                        <form method="POST" action="{{ route('admin.slides.move', [$app, $slide]) }}">
                            @csrf
                            <input type="hidden" name="direction" value="up">
                            <button type="submit" class="btn btn-move" @disabled($loop->first)>↑ Yukarı</button>
                        </form>

                        <form method="POST" action="{{ route('admin.slides.move', [$app, $slide]) }}">
                            @csrf
                            <input type="hidden" name="direction" value="down">
                            <button type="submit" class="btn btn-move" @disabled($loop->last)>↓ Aşağı</button>
                        </form>

                        <a href="{{ route('admin.slides.edit', [$app, $slide]) }}" class="btn btn-edit">Düzenle</a>

                        <form method="POST" action="{{ route('admin.slides.destroy', [$app, $slide]) }}"
                            onsubmit="return confirm('Bu slayt silinecek. Emin misiniz?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">Sil</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="muted">Henüz slayt eklenmemiş.</p>
        @endforelse
    </div>
@endsection
