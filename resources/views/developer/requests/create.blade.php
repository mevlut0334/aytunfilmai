@extends('layouts.panel')

@section('title', 'Yeni Talep')
@section('panel_name', 'Geliştirici Paneli')

@section('content')
    <style>
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .muted { color: #6b7280; font-size: 13px; margin: 4px 0 8px; }
        .back { display: inline-block; margin-bottom: 16px; color: #0F172A; font-size: 14px; }
        .field { margin-bottom: 16px; max-width: 600px; }
        .field > label, .field > .label { display: block; font-size: 14px; margin-bottom: 4px; font-weight: 600; }
        .field select, .field textarea, .field > input { width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; font-family: inherit; background: #fff; }
        .image-row { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-bottom: 8px; }
        .image-row input[type=text] { flex: 1; min-width: 180px; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; }
        .btn { padding: 8px 16px; border: 0; border-radius: 6px; background: #D4A017; color: #0F172A; cursor: pointer; font-size: 13px; }
        .btn-light { background: #e5e7eb; }
        .btn:disabled { opacity: .5; cursor: not-allowed; }
    </style>

    @php
        $seriesOptions = [];

        foreach ($seriesByApp as $appId => $seriesList) {
            foreach ($seriesList as $series) {
                $seriesOptions[$appId][] = [
                    'id' => $series->id,
                    'title' => $series->translated('title', $language) ?? 'Dizi #'.$series->id,
                ];
            }
        }

        $oldSeriesId = (string) old('series_id');
        $oldNames = [];

        foreach (['characters', 'environments'] as $group) {
            $oldNames[$group] = array_values(array_map(
                fn ($row) => $row['name'] ?? '',
                (array) old($group, [])
            ));
        }
    @endphp

    <a class="back" href="{{ route('developer.requests.index') }}">&larr; Taleplerim</a>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
            <div>Görsel eklediysen dosyaları yeniden seçmen gerekir.</div>
        </div>
    @endif

    <div class="card">
        <h1>Yeni Talep</h1>
        <p class="muted">Üretebileceğin bölüm: {{ $balance }}</p>

        <form method="POST" action="{{ route('developer.requests.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="field">
                <label for="app_id">Uygulama</label>
                <select id="app_id" name="app_id" required>
                    @foreach ($apps as $app)
                        <option value="{{ $app->id }}" @selected((string) old('app_id') === (string) $app->id)>{{ $app->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="kind">Talep türü</label>
                <select id="kind" name="kind" required>
                    <option value="new" @selected(old('kind') === 'new')>Yeni dizi</option>
                    <option value="continuation" @selected(old('kind') === 'continuation')>Mevcut dizinin devamı</option>
                </select>
            </div>

            <div class="field" id="series-field">
                <label for="series_id">Dizi</label>
                <select id="series_id" name="series_id"></select>
            </div>

            <div class="field">
                <label for="note">Konu / senaryo</label>
                <textarea id="note" name="note" rows="8" maxlength="5000" required>{{ old('note') }}</textarea>
            </div>

            <div class="field">
                <label for="episode_count">Bölüm sayısı</label>
                <input id="episode_count" type="number" name="episode_count" min="1" max="{{ min($balance, 1000) }}" step="1" value="{{ old('episode_count') }}" required>
            </div>

            <p class="muted">Görseller isteğe bağlı. Toplam en fazla {{ $maxImages }} görsel; JPG, PNG ya da WEBP, her biri en fazla 5 MB. Adları senaryoda geçtiği gibi yaz.</p>

            <div class="field">
                <span class="label">Karakter görselleri</span>
                <div id="characters"></div>
                <button type="button" class="btn btn-light add-image" data-group="characters">+ Karakter ekle</button>
            </div>

            <div class="field">
                <span class="label">Ortam görselleri</span>
                <div id="environments"></div>
                <button type="button" class="btn btn-light add-image" data-group="environments">+ Ortam ekle</button>
            </div>

            <button type="submit" class="btn">Talebi Gönder</button>
        </form>
    </div>

    <script>
        const seriesOptions = @json($seriesOptions);
        const oldSeriesId = @json($oldSeriesId);
        const oldNames = @json($oldNames);
        const maxImages = @json($maxImages);

        const appSelect = document.getElementById('app_id');
        const kindSelect = document.getElementById('kind');
        const seriesField = document.getElementById('series-field');
        const seriesSelect = document.getElementById('series_id');
        const addButtons = document.querySelectorAll('.add-image');
        let rowIndex = 0;

        function fillSeries() {
            const list = seriesOptions[appSelect.value] || [];
            seriesSelect.replaceChildren(new Option(list.length ? 'Dizi seçin' : 'Bu uygulamada dizi yok', ''));

            list.forEach(function (series) {
                const selected = String(series.id) === oldSeriesId;
                seriesSelect.add(new Option(series.title, series.id, selected, selected));
            });
        }

        function toggleSeries() {
            const isContinuation = kindSelect.value === 'continuation';
            seriesField.hidden = !isContinuation;
            seriesSelect.required = isContinuation;
        }

        function updateButtons() {
            const full = document.querySelectorAll('.image-row').length >= maxImages;
            addButtons.forEach(function (button) { button.disabled = full; });
        }

        function addRow(group, name) {
            if (document.querySelectorAll('.image-row').length >= maxImages) {
                return;
            }

            const index = rowIndex++;
            const row = document.createElement('div');
            row.className = 'image-row';

            const file = document.createElement('input');
            file.type = 'file';
            file.name = group + '[' + index + '][file]';
            file.accept = '.jpg,.jpeg,.png,.webp';
            file.required = true;
            file.addEventListener('change', function () {
                const tooBig = file.files[0] && file.files[0].size > 5 * 1024 * 1024;
                file.setCustomValidity(tooBig ? 'Görsel en fazla 5 MB olabilir.' : '');
                file.reportValidity();
            });

            const text = document.createElement('input');
            text.type = 'text';
            text.name = group + '[' + index + '][name]';
            text.placeholder = group === 'characters' ? 'Karakter adı (ör. Elif)' : 'Ortam adı (ör. Eski liman)';
            text.maxLength = 100;
            text.required = true;
            text.value = name || '';

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'btn btn-light';
            remove.textContent = 'Kaldır';
            remove.addEventListener('click', function () {
                row.remove();
                updateButtons();
            });

            row.append(file, text, remove);
            document.getElementById(group).append(row);
            updateButtons();
        }

        appSelect.addEventListener('change', fillSeries);
        kindSelect.addEventListener('change', toggleSeries);
        addButtons.forEach(function (button) {
            button.addEventListener('click', function () { addRow(button.dataset.group); });
        });

        fillSeries();
        toggleSeries();
        ['characters', 'environments'].forEach(function (group) {
            oldNames[group].forEach(function (name) { addRow(group, name); });
        });
    </script>
@endsection
