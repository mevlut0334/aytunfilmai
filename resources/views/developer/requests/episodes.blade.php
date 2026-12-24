@extends('layouts.panel')

@section('title', 'Teslim Edilen Bölümler')
@section('panel_name', 'Geliştirici Paneli')

@section('content')
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #e5e7eb; font-size: 14px; vertical-align: top; }
        th { color: #6b7280; font-weight: 600; }
        .btn { display: inline-block; padding: 8px 16px; border: 0; border-radius: 6px; background: #D4A017; color: #0F172A; font-size: 13px; cursor: pointer; }
        .btn-outline { background: transparent; border: 1px solid #D4A017; }
        .success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .muted { color: #6b7280; font-size: 14px; }
        .head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 8px; }
        .head h1 { margin: 0; }
        .watch { display: block; margin-bottom: 4px; }
        .revision-form { margin-top: 8px; }
        .revision-form textarea { display: block; width: 100%; min-width: 220px; box-sizing: border-box; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font: inherit; margin-bottom: 6px; }
        .revision-note { max-width: 320px; white-space: pre-line; overflow-wrap: anywhere; }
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
        <div class="head">
            <h1>Talep #{{ $contentRequest->id }} Bölümleri</h1>
            <a href="{{ route('developer.requests.index') }}">Taleplerime dön</a>
        </div>
        <p class="muted">Teslim edilen: {{ $episodes->count() }} / {{ $contentRequest->episode_count }}</p>

        @if ($episodes->isEmpty())
            <p class="muted">Henüz teslim edilen bölüm yok.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Sezon</th>
                        <th>Bölüm</th>
                        <th>Başlık</th>
                        <th>Video</th>
                        <th>Durum</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($episodes as $episode)
                        <tr>
                            <td>{{ $episode->season->number }}</td>
                            <td>{{ $episode->number }}</td>
                            <td>{{ $episode->translated('title', $language) ?? '-' }}</td>
                            <td>
                                @forelse ($episode->videos as $video)
                                    <a class="watch" href="{{ $video->video_url }}" target="_blank" rel="noopener noreferrer">
                                        İzle ({{ $video->language->name }})
                                    </a>
                                @empty
                                    -
                                @endforelse
                            </td>
                            <td>
                                @if ($episode->approval_status === \App\Models\Episode::APPROVAL_PENDING)
                                    <form method="POST" action="{{ route('developer.episodes.approve', $episode) }}"
                                          onsubmit="return confirm('Bu bölümü onaylıyor musunuz?')">
                                        @csrf
                                        <button type="submit" class="btn">Onayla</button>
                                    </form>

                                    <form method="POST" action="{{ route('developer.episodes.revision', $episode) }}" class="revision-form">
                                        @csrf
                                        <textarea name="revision_note" rows="3" maxlength="2000" required
                                                  placeholder="Neyin değişmesini istiyorsunuz?"></textarea>
                                        <button type="submit" class="btn btn-outline">Revizyon iste</button>
                                    </form>
                                @elseif ($episode->approval_status === \App\Models\Episode::APPROVAL_APPROVED)
                                    Onaylandı
                                @elseif ($episode->approval_status === \App\Models\Episode::APPROVAL_REVISION)
                                    Revizyon istendi
                                    <div class="muted revision-note">{{ $episode->revision_note }}</div>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
