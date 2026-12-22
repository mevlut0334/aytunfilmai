<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\App;
use App\Models\Language;
use App\Models\Series;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SeriesController extends Controller
{
    private const FIELDS = ['title', 'description', 'cover_url', 'poster_url'];

    public function index(Request $request): View
    {
        $appId = $request->integer('app') ?: null;

        $seriesList = Series::with(['app', 'translations'])
            ->when($appId, fn ($query) => $query->where('app_id', $appId))
            ->latest('id')
            ->get();

        return view('admin.series.index', [
            'seriesList' => $seriesList,
            'apps' => App::orderBy('name')->get(),
            'appId' => $appId,
            'languages' => $this->languages(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.series.form', [
            'series' => null,
            'values' => collect(),
            'apps' => App::orderBy('name')->get(),
            'appId' => $request->integer('app') ?: null,
            'languages' => $this->languages(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $languages = $this->languages();

        $data = $request->validate($this->translationRules($languages) + [
            'app_id' => ['required', 'exists:apps,id'],
        ], $this->messages());

        DB::transaction(function () use ($data, $languages) {
            $series = Series::create(['app_id' => $data['app_id']]);

            $this->saveTranslations($series, $data['translations'], $languages);
        });

        return redirect()->route('admin.series.index')
            ->with('success', 'Dizi eklendi.');
    }

    public function edit(Series $series): View
    {
        return view('admin.series.form', [
            'series' => $series,
            'values' => $series->translations->keyBy('language_id'),
            'apps' => App::orderBy('name')->get(),
            'appId' => $series->app_id,
            'languages' => $this->languages(),
        ]);
    }

    public function update(Request $request, Series $series): RedirectResponse
    {
        $languages = $this->languages();

        // Uygulama sonradan değiştirilemez, yalnızca çeviriler güncellenir.
        $data = $request->validate($this->translationRules($languages), $this->messages());

        DB::transaction(function () use ($series, $data, $languages) {
            $this->saveTranslations($series, $data['translations'], $languages);
            $series->touch();
        });

        return redirect()->route('admin.series.index')
            ->with('success', 'Dizi güncellendi.');
    }

    public function destroy(Series $series): RedirectResponse
    {
        // Çeviriler veritabanında diziyle birlikte silinir (cascade).
        $series->delete();

        return redirect()->route('admin.series.index')
            ->with('success', 'Dizi silindi.');
    }

    private function languages()
    {
        return Language::orderByDesc('is_default')->orderBy('name')->get();
    }

    private function translationRules($languages): array
    {
        $rules = ['translations' => ['required', 'array']];

        foreach ($languages as $language) {
            $prefix = "translations.{$language->id}";

            $rules["{$prefix}.title"] = [$language->is_default ? 'required' : 'nullable', 'string', 'max:255'];
            $rules["{$prefix}.description"] = ['nullable', 'string', 'max:5000'];
            $rules["{$prefix}.cover_url"] = ['nullable', 'url:http,https', 'max:2048'];
            $rules["{$prefix}.poster_url"] = ['nullable', 'url:http,https', 'max:2048'];
        }

        return $rules;
    }

    private function messages(): array
    {
        return [
            'app_id.required' => 'Uygulama seçmelisiniz.',
            'app_id.exists' => 'Seçilen uygulama bulunamadı.',
            'translations.required' => 'Dizi bilgilerini girmelisiniz.',
            'translations.*.title.required' => 'Varsayılan dildeki başlık zorunludur.',
            'translations.*.title.max' => 'Başlık en fazla 255 karakter olabilir.',
            'translations.*.description.max' => 'Açıklama en fazla 5000 karakter olabilir.',
            'translations.*.cover_url.url' => 'Kapak linki http:// ya da https:// ile başlayan geçerli bir adres olmalıdır.',
            'translations.*.cover_url.max' => 'Kapak linki en fazla 2048 karakter olabilir.',
            'translations.*.poster_url.url' => 'Afiş linki http:// ya da https:// ile başlayan geçerli bir adres olmalıdır.',
            'translations.*.poster_url.max' => 'Afiş linki en fazla 2048 karakter olabilir.',
        ];
    }

    private function saveTranslations(Series $series, array $translations, $languages): void
    {
        foreach ($languages as $language) {
            $input = $translations[$language->id] ?? [];

            $values = [];
            foreach (self::FIELDS as $field) {
                $values[$field] = $input[$field] ?? null;
            }

            // Bir dilde hiçbir alan dolu değilse o dilin satırı tutulmaz.
            if (collect($values)->filter(fn ($value) => filled($value))->isEmpty()) {
                $series->translations()->where('language_id', $language->id)->delete();

                continue;
            }

            $series->translations()->updateOrCreate(['language_id' => $language->id], $values);
        }
    }
}
