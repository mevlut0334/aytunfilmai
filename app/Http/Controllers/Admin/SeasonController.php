<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Season;
use App\Models\Series;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SeasonController extends Controller
{
    private const FIELDS = ['title', 'description', 'cover_url', 'poster_url'];

    public function index(Series $series): View
    {
        return view('admin.seasons.index', [
            'series' => $series,
            'seasons' => $series->seasons()->with('translations')->get(),
            'languages' => $this->languages(),
        ]);
    }

    public function create(Series $series): View
    {
        return view('admin.seasons.form', [
            'series' => $series,
            'season' => null,
            'values' => collect(),
            'nextNumber' => (int) $series->seasons()->max('number') + 1,
            'languages' => $this->languages(),
        ]);
    }

    public function store(Request $request, Series $series): RedirectResponse
    {
        $languages = $this->languages();

        $data = $request->validate($this->rules($series, $languages), $this->messages());

        DB::transaction(function () use ($series, $data, $languages) {
            // Sezonun uygulaması her zaman dizisinden alınır.
            $season = Season::create([
                'app_id' => $series->app_id,
                'series_id' => $series->id,
                'number' => $data['number'],
            ]);

            $this->saveTranslations($season, $data['translations'], $languages);
        });

        return redirect()->route('admin.seasons.index', $series)
            ->with('success', 'Sezon eklendi.');
    }

    public function edit(Season $season): View
    {
        return view('admin.seasons.form', [
            'series' => $season->series,
            'season' => $season,
            'values' => $season->translations->keyBy('language_id'),
            'nextNumber' => $season->number,
            'languages' => $this->languages(),
        ]);
    }

    public function update(Request $request, Season $season): RedirectResponse
    {
        $languages = $this->languages();

        $data = $request->validate($this->rules($season->series, $languages, $season), $this->messages());

        DB::transaction(function () use ($season, $data, $languages) {
            $season->update(['number' => $data['number']]);
            $this->saveTranslations($season, $data['translations'], $languages);
            $season->touch();
        });

        return redirect()->route('admin.seasons.index', $season->series_id)
            ->with('success', 'Sezon güncellendi.');
    }

    public function destroy(Season $season): RedirectResponse
    {
        $seriesId = $season->series_id;

        // Çeviriler veritabanında sezonla birlikte silinir (cascade).
        $season->delete();

        return redirect()->route('admin.seasons.index', $seriesId)
            ->with('success', 'Sezon silindi.');
    }

    private function languages()
    {
        return Language::orderByDesc('is_default')->orderBy('name')->get();
    }

    private function rules(Series $series, $languages, ?Season $season = null): array
    {
        $rules = [
            'number' => [
                'required',
                'integer',
                'min:1',
                'max:999',
                Rule::unique('seasons', 'number')->where('series_id', $series->id)->ignore($season?->id),
            ],
            'translations' => ['required', 'array'],
        ];

        foreach ($languages as $language) {
            $prefix = "translations.{$language->id}";

            $rules["{$prefix}.title"] = ['nullable', 'string', 'max:255'];
            $rules["{$prefix}.description"] = ['nullable', 'string', 'max:5000'];
            $rules["{$prefix}.cover_url"] = ['nullable', 'url:http,https', 'max:2048'];
            $rules["{$prefix}.poster_url"] = ['nullable', 'url:http,https', 'max:2048'];
        }

        return $rules;
    }

    private function messages(): array
    {
        return [
            'number.required' => 'Sezon numarası zorunludur.',
            'number.integer' => 'Sezon numarası tam sayı olmalıdır.',
            'number.min' => 'Sezon numarası en az 1 olmalıdır.',
            'number.max' => 'Sezon numarası en fazla 999 olabilir.',
            'number.unique' => 'Bu dizide bu numarada bir sezon zaten var.',
            'translations.*.title.max' => 'Başlık en fazla 255 karakter olabilir.',
            'translations.*.description.max' => 'Açıklama en fazla 5000 karakter olabilir.',
            'translations.*.cover_url.url' => 'Kapak linki http:// ya da https:// ile başlayan geçerli bir adres olmalıdır.',
            'translations.*.cover_url.max' => 'Kapak linki en fazla 2048 karakter olabilir.',
            'translations.*.poster_url.url' => 'Afiş linki http:// ya da https:// ile başlayan geçerli bir adres olmalıdır.',
            'translations.*.poster_url.max' => 'Afiş linki en fazla 2048 karakter olabilir.',
        ];
    }

    private function saveTranslations(Season $season, array $translations, $languages): void
    {
        foreach ($languages as $language) {
            $input = $translations[$language->id] ?? [];

            $values = [];
            foreach (self::FIELDS as $field) {
                $values[$field] = $input[$field] ?? null;
            }

            // Bir dilde hiçbir alan dolu değilse o dilin satırı tutulmaz.
            if (collect($values)->filter(fn ($value) => filled($value))->isEmpty()) {
                $season->translations()->where('language_id', $language->id)->delete();

                continue;
            }

            $season->translations()->updateOrCreate(['language_id' => $language->id], $values);
        }
    }
}
