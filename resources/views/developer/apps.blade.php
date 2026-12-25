@extends('layouts.panel')

@section('title', 'Uygulamalarım')
@section('panel_name', 'Geliştirici Paneli')

@section('content')
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        th { color: #6b7280; font-weight: 600; }
        .app-row td { border-bottom: 0; }
        .btn { display: inline-block; padding: 8px 16px; border: 0; border-radius: 6px; background: #D4A017; color: #0F172A; font-size: 13px; cursor: pointer; }
        .btn-outline { background: transparent; border: 1px solid #D4A017; }
        .success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .muted { color: #6b7280; font-size: 13px; }
        .direct { display: flex; align-items: center; gap: 10px; }
        .auto { background: #f8fafc; border-radius: 6px; padding: 12px; }
        .auto label { display: block; margin: 8px 0 4px; color: #6b7280; font-size: 13px; }
        .auto select, .auto textarea { padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font: inherit; }
        .auto textarea { display: block; width: 100%; max-width: 520px; }
        .auto .actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px; }
        code { background: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-size: 13px; }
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
        <h1>Uygulamalarım</h1>

        @if ($apps->isEmpty())
            <p class="muted">Henüz size atanmış uygulama yok. Uygulamalar süper admin tarafından eklenir.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Ad</th>
                        <th>Slug</th>
                        <th>Oluşturulma</th>
                        <th>Direkt yayın</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($apps as $app)
                        @php
                            // Hata sonrası yazılanlar yalnızca gönderilen uygulamanın formunda kalır.
                            $submitted = (int) old('form_app') === $app->id;
                            $weekly = (int) ($submitted ? old('weekly_count') : $app->autonomous_weekly_count);
                            $note = $submitted ? old('note') : $app->autonomous_note;
                        @endphp

                        <tr class="app-row">
                            <td>{{ $app->name }}</td>
                            <td><code>{{ $app->slug }}</code></td>
                            <td>{{ $app->created_at?->format('d.m.Y H:i') ?? '-' }}</td>
                            <td>
                                <form method="POST" action="{{ route('developer.apps.direct-publish', $app) }}" class="direct"
                                      onsubmit="return confirm('{{ $app->direct_publish ? 'Direkt yayın kapatılsın mı?' : 'Direkt yayın açılsın mı? Teslim edilen bölümler onayınız beklenmeden onaylanır.' }}')">
                                    @csrf
                                    <span>{{ $app->direct_publish ? 'Açık' : 'Kapalı' }}</span>
                                    <button type="submit" class="btn {{ $app->direct_publish ? 'btn-outline' : '' }}">
                                        {{ $app->direct_publish ? 'Kapat' : 'Aç' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4">
                                <form method="POST" action="{{ route('developer.apps.autonomous', $app) }}" class="auto">
                                    @csrf
                                    <input type="hidden" name="form_app" value="{{ $app->id }}">

                                    <strong>Otonom mod: {{ $app->is_autonomous ? 'Açık' : 'Kapalı' }}</strong>

                                    <label for="weekly-{{ $app->id }}">Haftalık bölüm sayısı</label>
                                    <select id="weekly-{{ $app->id }}" name="weekly_count" required>
                                        <option value="">Seçin</option>
                                        @for ($i = 1; $i <= \App\Models\App::MAX_WEEKLY_EPISODES; $i++)
                                            <option value="{{ $i }}" @selected($weekly === $i)>{{ $i }}</option>
                                        @endfor
                                    </select>

                                    <label for="note-{{ $app->id }}">Not (isteğe bağlı)</label>
                                    <textarea id="note-{{ $app->id }}" name="note" rows="3" maxlength="5000"
                                              placeholder="Yeni dizi mi, devam mı, konusu ne olsun?">{{ $note }}</textarea>

                                    <div class="actions">
                                        <button type="submit" name="is_autonomous" value="1" class="btn">
                                            {{ $app->is_autonomous ? 'Kaydet' : 'Otonom modu aç' }}
                                        </button>

                                        @if ($app->is_autonomous)
                                            <button type="submit" name="is_autonomous" value="0" class="btn btn-outline"
                                                    formnovalidate onclick="return confirm('Otonom mod kapatılsın mı?')">
                                                Otonom modu kapat
                                            </button>
                                        @endif
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <p class="muted" style="margin-top: 16px;">
                <strong>Direkt yayın:</strong> Açıkken teslim edilen bölümler onayınız beklenmeden "Onaylandı" olur
                ve bu bölümler için revizyon isteyemezsiniz. Yayına alma yine süper admin tarafından yapılır.
                Ayar yalnızca açıldıktan sonra teslim edilen bölümleri etkiler.
            </p>

            <p class="muted">
                <strong>Otonom mod:</strong> Talep açmadan, her 7 günde seçtiğiniz sayıda bölüm üretilmesi hedeflenir.
                Haftalık sayıyı değiştirmek yeni bir 7 günlük döngü başlatır, yalnızca notu değiştirmek başlatmaz.
                Otonom bölümler onayınıza gönderilmez.
            </p>

            <p class="muted">
                Mobil uygulamanızda her istekte <code>X-App-Slug</code> başlığına yukarıdaki slug değerini yazın.
            </p>
        @endif
    </div>
@endsection
